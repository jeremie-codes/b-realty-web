<footer class="rt-footer">
    <div class="rt-wrap rt-footer-inner">
        <div><a class="rt-brand" href="{{ route('home') }}">⌂ B-REALTY</a>
            <p>{{ $locale === 'en' ? 'Verified real estate for buying, renting and financing.' : 'Des biens vérifiés pour acheter, louer et financer votre projet.' }}
            </p>
        </div>
        <div><strong>{{ $locale === 'en' ? 'Explore' : 'Explorer' }}</strong>
            <p><a href="{{ route('properties.index') }}">{{ $locale === 'en' ? 'Properties' : 'Propriétés' }}</a>
            </p>
            <p><a href="{{ route('services.index') }}">Services</a></p>
            <p><a href="{{ route('partners.index') }}">{{ $locale === 'en' ? 'Partners' : 'Partenaires' }}</a>
            </p>
            <p><a href="{{ route('financing.index') }}">{{ $locale === 'en' ? 'Financing' : 'Prêts' }}</a></p>
        </div>
        <div><strong>Contact</strong>
            <p>Kinshasa, RD Congo</p>
            <p><a href="tel:+243819429904">+243 819 429 904</a></p>
        </div>
    </div>
    <div class="rt-wrap" style="margin-top:32px;border-top:1px solid #454545;padding-top:16px;color:#bbb;font-size:12px">
        ©
        {{ date('Y') }} B-Realty</div>
</footer>
