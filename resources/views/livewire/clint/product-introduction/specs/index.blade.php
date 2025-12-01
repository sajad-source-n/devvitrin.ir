<div x-show="activeTab === 'specs-SM'" x-transition>
    <div class="card-SM">
        <h2>مشخصات فنی</h2>
        <ul>@forelse ($product->features as $feature)
                <li class="li-SM">
                    {{ $feature->categoryFeature->name }}:
                    {{ $feature->categoryFeatureValue->value }}
                </li>
            @empty
                <li class="li-SM text-gray-500">هنوز مقداری ثبت نشده</li>
            @endforelse

        </ul>
    </div>
</div>
