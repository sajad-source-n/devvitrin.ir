<div>
    <div class="slider-container" id="slider-container">
        @foreach ($slides as $slide)
            <img
                src="{{ $slide['url'] }}"
                alt="{{ $slide['title'] }}"
                title="{{ $slide['title'] }}"
                class="slide {{ $loop->first ? 'active' : '' }}">
        @endforeach
        <div class="nav-controls">
            <img src="{{ asset('layouts/client/icons/png/back.png')}}" class="nav-img next" alt="">
            <img src="{{ asset('layouts/client/icons/png/next.png')}}" class="nav-img prev" alt="">
        </div>
        <div class="dots" id="dots"></div>
    </div>
</div>


