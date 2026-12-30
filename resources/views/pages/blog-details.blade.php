@extends('layouts.master')
@section('title', $blog->title ?? 'Blog Details')
@section('content')

    <!-- main-area -->
    <main class="main-area fix">

        <!-- breadcrumb-area -->
        <section class="breadcrumb__area breadcrumb__bg" data-background="https://www.ambedkariti.com/https://www.ambedkariti.com/assets/img/bg/breadcrumb_bg.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb__content">
                            <h3 class="title">{{ $blog->title }}</h3>
                            <nav class="breadcrumb">
                                <span property="itemListElement" typeof="ListItem">
                                    <a href="{{ route('home') }}">Home</a>
                                </span>
                                <span class="breadcrumb-separator"><i class="fas fa-angle-right"></i></span>
                                <span property="itemListElement" typeof="ListItem">
                                    <a href="{{ route('our-blogs') }}">Blogs</a>
                                </span>
                                <span class="breadcrumb-separator"><i class="fas fa-angle-right"></i></span>
                                <span property="itemListElement" typeof="ListItem">{{ $blog->title }}</span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="breadcrumb__shape-wrap">
                <img src="https://www.ambedkariti.com/assets/img/others/breadcrumb_shape01.svg" alt="img" class="alltuchtopdown">
                <img src="https://www.ambedkariti.com/assets/img/others/breadcrumb_shape02.svg" alt="img" data-aos="fade-right" data-aos-delay="300">
                <img src="https://www.ambedkariti.com/assets/img/others/breadcrumb_shape03.svg" alt="img" data-aos="fade-up" data-aos-delay="400">
                <img src="https://www.ambedkariti.com/assets/img/others/breadcrumb_shape04.svg" alt="img" data-aos="fade-down-left" data-aos-delay="400">
                <img src="https://www.ambedkariti.com/assets/img/others/breadcrumb_shape05.svg" alt="img" data-aos="fade-left" data-aos-delay="400">
            </div>
        </section>
        <!-- breadcrumb-area-end -->

        <!-- blog-details-area -->
        <section class="blog-details-area section-py-120">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-8">
                        <div class="blog__details-wrapper">
                            
                            {{-- ✅ Dynamic Featured Image --}}
                            <div class="blog__details-thumb">
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                            </div>
                            
                            <div class="blog__details-content">
                                
                                {{-- ✅ Dynamic Meta Info --}}
                                <div class="blog__post-meta">
                                    <ul class="list-wrap">
                                        <li><i class="flaticon-calendar"></i> {{ $blog->created_at->format('d F, Y') }}</li>
                                        <li><i class="flaticon-user-1"></i> By <a href="#">{{ $blog->author ?? 'Admin' }}</a></li>
                                      
                                    </ul>
                                </div>
                                
                                {{-- ✅ Dynamic Title --}}
                                <h3 class="title">{{ $blog->title }}</h3>
                                
                            {{-- ✅ Dynamic Content --}}
<div class="blog-body-content">
    {!! $blog->content !!}
</div>
                               
                            </div>
                        </div>
                    </div>
                    
                    {{-- Sidebar (already dynamic) --}}
                    <div class="col-xl-3 col-lg-4">
                        <aside class="blog-sidebar">
                            <div class="blog-widget">
                                <h4 class="widget-title">Latest Post</h4>
                                
                                @if(isset($latestBlogs) && $latestBlogs->isNotEmpty())
                                    @foreach($latestBlogs as $recent)
                                        <div class="rc-post-item">
                                            <div class="rc-post-thumb">
                                                <a href="{{ route('blog.details', $recent->slug) }}">
                                                    <img src="{{ asset('storage/' . $recent->image) }}" alt="{{ $recent->title }}">
                                                </a>
                                            </div>
                                            <div class="rc-post-content">
                                                <span class="date"><i class="flaticon-calendar"></i> {{ $recent->created_at->format('F d, Y') }}</span>
                                                <h4 class="title">
                                                    <a href="{{ route('blog.details', $recent->slug) }}">{{ \Illuminate\Support\Str::limit($recent->title, 40) }}</a>
                                                </h4>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted">No recent posts found.</p>
                                @endif
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </section>
        <!-- blog-details-area-end -->

    </main>
    <!-- main-area-end -->

@endsection 