<div x-show="activeTab === 'reviews-SM'" x-transition>
    <div class="card-SM">
        <h2>نظرات کاربران</h2>

        <div id="reviewList-SM">
            @forelse($reviews as $review)
                @php
                    $user = $review->user;

                    $userImage = $user && $user->picture
                        ? asset($user->picture)
                        : asset('layouts/client/icons/png/user.png');
                @endphp

                <div class="review-SM">
                    <img src="{{ $userImage }}" alt="{{ $user->name ?? 'کاربر' }}">
                    <div>
                        <div class="username-SM">{{ $user->name ?? 'کاربر مهمان' }}</div>
                        <div style="white-space: normal; word-wrap: break-word;    width: 900px;">
                            {{ $review->comment }}
                        </div>

                    </div>
                </div>
            @empty
                <div class="text-gray-500 text-sm mt-2">هنوز نظری ثبت نشده است.</div>
            @endforelse
        </div>
        <style> .add-review-SM textarea{
                color: #3f3f3f!important;
            }</style>
        <div class="add-review-SM mt-4">
            <textarea
                wire:model.defer="comment"
                class="styled-textarea"
                rows="3"
                placeholder="نظر خود را بنویس...">
            </textarea>
            {{$reviews->links('layouts.admin.pagination.pagination')}}
            <button wire:click="save">ارسال نظر ✨</button>
        </div>

    </div>
</div>
