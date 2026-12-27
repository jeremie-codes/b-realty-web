<?php

namespace Tests\Feature;

use App\Models\AgentRepresentationRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default' => 'array', 'b-realty.admin.email' => 'admin@example.test']);
    }

    public function test_register_page_renders_the_stepper_and_agent_search(): void
    {
        $this->get(route('register', ['locale' => 'fr']))
            ->assertOk()
            ->assertSee('Êtes-vous un agent immobilier ?')
            ->assertSee('data-search-url=', false)
            ->assertSee('client_intentions[]', false);
    }

    public function test_agent_registration_creates_active_account_pending_admin_verification_and_blocks_professional_access(): void
    {
        $this->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
            'account_type' => 'agent',
            'email' => 'new-agent@example.test',
            'phone' => '+243800000024',
            'professional_id' => 'AG-204',
        ]))->assertRedirect(route('account.index', ['locale' => 'fr']));

        $agent = User::where('email', 'new-agent@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($agent);
        $this->assertSame('agent', $agent->role);
        $this->assertSame('active', $agent->status);
        $this->assertSame('pending', $agent->agent_verification_status);
        $this->assertSame('Nadia Amina Ilunga', $agent->name);

        $this->get(route('account.profile', ['locale' => 'fr']))->assertOk();
        $this->get(route('account.agent-representation.index', ['locale' => 'fr']))->assertOk();
        $this->get(route('account.properties.index', ['locale' => 'fr']))->assertForbidden();
        $this->get(route('account.viewing-requests.index', ['locale' => 'fr']))->assertNotFound();
        $this->actingAs($agent, 'sanctum')->getJson('/api/v1/agent/properties')->assertForbidden();
    }

    public function test_client_registration_saves_buy_or_rent_intention(): void
    {
        $this->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
            'account_type' => 'client',
            'client_intentions' => ['buy_rent'],
            'representative_choice' => 'platform_match',
        ]))->assertRedirect(route('account.index', ['locale' => 'fr']));

        $client = User::where('email', 'new-client@example.test')->firstOrFail();
        $this->assertSame(['buy_rent'], $client->client_intentions);
        $this->assertDatabaseHas('agent_representation_requests', [
            'client_id' => $client->id,
            'request_type' => 'platform_match',
            'status' => 'pending_assignment',
        ]);
    }

    public function test_client_registration_saves_sell_or_rent_intention(): void
    {
        $this->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
            'email' => 'seller@example.test', 'phone' => '+243800000022',
            'account_type' => 'client', 'client_intentions' => ['sell_rent'],
            'representative_choice' => 'platform_match',
        ]))->assertRedirect(route('account.index', ['locale' => 'fr']));

        $this->assertSame(['sell_rent'], User::where('email', 'seller@example.test')->firstOrFail()->client_intentions);
    }

    public function test_client_registration_saves_both_intentions(): void
    {
        $this->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
            'email' => 'both@example.test', 'phone' => '+243800000023',
            'account_type' => 'client', 'client_intentions' => ['buy_rent', 'sell_rent'],
            'representative_choice' => 'platform_match',
        ]))->assertRedirect(route('account.index', ['locale' => 'fr']));

        $this->assertSame(['buy_rent', 'sell_rent'], User::where('email', 'both@example.test')->firstOrFail()->client_intentions);
    }

    public function test_client_can_request_a_verified_agent_and_agent_acceptance_activates_the_connection(): void
    {
        $agent = User::factory()->verifiedAgent()->create(['name' => 'Agent Vérifié']);

        $this->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
            'account_type' => 'client',
            'client_intentions' => ['buy_rent'],
            'representative_choice' => 'existing_agent',
            'agent_id' => $agent->id,
        ]))->assertRedirect(route('account.index', ['locale' => 'fr']));

        $representationRequest = AgentRepresentationRequest::firstOrFail();
        $this->assertSame('pending_agent', $representationRequest->status);
        $this->assertNotNull($representationRequest->client_confirmed_at);

        $this->actingAs($agent)
            ->get(route('account.agent-representation.index', ['locale' => 'fr']))
            ->assertOk()
            ->assertSee('Accepter')
            ->assertSee('Refuser');

        $this->actingAs($agent)
            ->post(route('account.agent-representation.respond', ['locale' => 'fr', 'representationRequest' => $representationRequest]), ['decision' => 'accept'])
            ->assertRedirect();

        $this->assertDatabaseHas('agent_representation_requests', [
            'id' => $representationRequest->id,
            'status' => 'active',
        ]);
        $this->assertNotNull($representationRequest->fresh()->agent_confirmed_at);
    }

    public function test_client_cannot_select_an_unverified_agent(): void
    {
        $agent = User::factory()->pendingAgent()->create();

        $this->from(route('register', ['locale' => 'fr']))
            ->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
                'account_type' => 'client',
                'client_intentions' => ['buy_rent'],
                'representative_choice' => 'existing_agent',
                'agent_id' => $agent->id,
            ]))
            ->assertSessionHasErrors('agent_id');

        $this->assertDatabaseMissing('users', ['email' => 'new-client@example.test']);
    }

    public function test_agent_search_only_returns_active_verified_agents(): void
    {
        $verified = User::factory()->verifiedAgent()->create(['name' => 'Mado Kanku', 'professional_id' => 'AG-SEARCH-1']);
        User::factory()->pendingAgent()->create(['name' => 'Mado Kanku Pending']);
        User::factory()->verifiedAgent()->create(['name' => 'Inactive Agent', 'status' => 'inactive']);

        $this->getJson(route('register.agents.search', ['locale' => 'fr', 'q' => 'Mado']))
            ->assertOk()
            ->assertJsonCount(1, 'agents')
            ->assertJsonPath('agents.0.id', $verified->id)
            ->assertJsonPath('agents.0.professional_id', 'AG-SEARCH-1');
    }

    public function test_invitation_is_matched_on_agent_signup_and_needs_verified_agent_acceptance(): void
    {
        $this->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
            'account_type' => 'client', 'client_intentions' => ['sell_rent'],
            'representative_choice' => 'invite_agent',
            'invited_name' => 'Agent Invité', 'invited_phone' => '+243800000099',
            'invited_email' => 'invited-agent@example.test',
        ]))->assertRedirect(route('account.index', ['locale' => 'fr']));

        $invitation = AgentRepresentationRequest::firstOrFail();
        $this->assertSame('pending_invitation', $invitation->status);
        $this->assertSame(64, strlen($invitation->invite_code));
        $this->get(route('account.agent-representation.index', ['locale' => 'fr']))
            ->assertOk()
            ->assertSee($invitation->invite_code);

        $this->post(route('logout', ['locale' => 'fr']))->assertRedirect();
        $this->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
            'account_type' => 'agent', 'email' => 'invited-agent@example.test',
            'phone' => '+243800000099', 'invitation_code' => $invitation->invite_code,
        ]))->assertRedirect(route('account.index', ['locale' => 'fr']));

        $agent = User::where('email', 'invited-agent@example.test')->firstOrFail();
        $this->assertSame('pending', $agent->agent_verification_status);
        $this->assertSame('pending_agent', $invitation->fresh()->status);
        $this->assertSame($agent->id, $invitation->fresh()->agent_id);

        $this->post(route('account.agent-representation.respond', ['locale' => 'fr', 'representationRequest' => $invitation]), ['decision' => 'accept'])
            ->assertForbidden();

        $agent->update(['agent_verification_status' => 'verified']);
        $this->actingAs($agent)
            ->post(route('account.agent-representation.respond', ['locale' => 'fr', 'representationRequest' => $invitation]), ['decision' => 'accept'])
            ->assertRedirect();
        $this->assertSame('active', $invitation->fresh()->status);
    }

    public function test_agent_can_decline_a_representation_request(): void
    {
        $agent = User::factory()->verifiedAgent()->create();
        $client = User::factory()->create();
        $representationRequest = AgentRepresentationRequest::create([
            'request_type' => 'existing_agent', 'status' => 'pending_agent',
            'client_id' => $client->id, 'agent_id' => $agent->id,
            'client_name' => $client->name, 'client_email' => $client->email,
            'client_confirmed_at' => now(),
        ]);

        $this->actingAs($agent)
            ->post(route('account.agent-representation.respond', ['locale' => 'fr', 'representationRequest' => $representationRequest]), ['decision' => 'decline'])
            ->assertRedirect();

        $this->assertSame('declined', $representationRequest->fresh()->status);
    }

    public function test_platform_match_request_is_persisted_for_admin_assignment(): void
    {
        $this->post(route('register.store', ['locale' => 'fr']), $this->profilePayload([
            'account_type' => 'client', 'client_intentions' => ['buy_rent', 'sell_rent'],
            'representative_choice' => 'platform_match',
        ]))->assertRedirect(route('account.index', ['locale' => 'fr']));

        $this->assertDatabaseHas('agent_representation_requests', [
            'request_type' => 'platform_match',
            'status' => 'pending_assignment',
            'client_email' => 'new-client@example.test',
        ]);
    }

    private function profilePayload(array $overrides = []): array
    {
        return array_merge([
            'account_type' => 'client',
            'first_name' => 'Nadia',
            'post_name' => 'Amina',
            'last_name' => 'Ilunga',
            'email' => 'new-client@example.test',
            'phone' => '+243800000021',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'privacy_accepted' => '1',
            'client_intentions' => ['buy_rent'],
            'representative_choice' => 'platform_match',
        ], $overrides);
    }
}
