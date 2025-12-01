<div x-show="activeTab === 'desc-SM'">
    @if(!empty($product->short_description))
        <div class="card-SM">
            <h2>معرفی کوتاه</h2>
            <p
                x-ref="textIntro"
                :class="expandedIntro ? 'line-clamp-none' : 'line-clamp-3'"
                style="transition: all 0.3s ease;">
                {{ $product->short_description }}
            </p>
        </div>
    @endif

    @if(!empty($product->long_description))
        <div class="card-SM" style="margin-top: 30px">
            <h2>بررسی تخصصی</h2>
            <p
                x-ref="textReview"
                :class="expandedReview ? 'line-clamp-none' : 'line-clamp-3'"
                style="transition: all 0.3s ease;">
                {!! $product->long_description !!}
            </p>
        </div>
    @endif
</div>
