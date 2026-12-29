@extends('layouts.app')
@section('title', data_get($blog, 'meta_title', data_get($blog, 'title', 'Blog | Umerkot Events')))
@section('meta_description', data_get($blog, 'meta_description', data_get($blog, 'excerpt', data_get($blog, 'description', 'Umerkot Events blog and event planning ideas.'))))
@section('content')
<section class="page-hero">
    <div class="container position-relative">
        <div class="hero-kicker">
            Ideas & inspiration
        </div>
        <h1 class="mt-2">
            {{ data_get($blog, 'title', 'Article not found') }}
        </h1>
    </div>
</section>
<section class="section-pad">
    <div class="container">
        @if ($blog)
            @if (data_get($blog, 'image_url'))
                <img class="img-fluid rounded-4 mb-4" src="{{ data_get($blog, 'image_url') }}" alt="{{ data_get($blog, 'title') }}">
            @endif
            <article class="mx-auto" style="max-width: 850px">
                <div class="blog-meta mb-3">
                    {{ data_get($blog, 'category', 'Umerkot Events') }}
                </div>
                <div class="blog-content">
                    {!! nl2br(e(data_get($blog, 'content', data_get($blog, 'description', '')))) !!}
                </div>
            </article>
        @else
            <div class="alert alert-info">
                This article could not be found or the blog API is not configured.
            </div>
        @endif
        <a href="{{ route('blogs.index') }}" class="btn btn-outline-ue mt-4">Back to Blog</a>
    </div>
</section>
@endsection
