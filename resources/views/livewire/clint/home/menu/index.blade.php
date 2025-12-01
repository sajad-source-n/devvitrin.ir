<div>
    <nav id="menu" class="main-nav">
        <div class="nav-container">
            <ul class="menu">
                @foreach ($categories as $category)
                    <li class="has-submenu">

                        <a href="#">{{ $category->name }}</a>


                        @if ($category->children->isNotEmpty())
                            <ul class="submenu">
                                @foreach ($category->children as $child)
                                    <li>
                                        <a href="#">{{ $child->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
</div>
