@extends('layouts.base')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/manage_post/categories/css/article_category.css')}}">    
@endsection

@section('title', 'Categoría: ' . $category->name)

@section('content')

    @include('layouts.navbar')

    <div class="text-primary">
        <h2 class="fw-bold fs-1">{{  strtoupper($category->name)}} </h2>
    </div>

    <div class="article-container">
        @if($articles->isEmpty())
           <p>Esta categoría no tiene artículos asociados. Esta es tú oportunidad de ser un pionero y crear el prmier artículo sobre este tema.</p>
        @else
            
            @foreach($articles as $article)
                <article class="article">
                    <img src="{{asset('storage/' . $article->image)}}" class="img">

                    <div class="card-body">
                        <a href="{{route('articles.show', $article->slug)}}">
                            <h2 class="title">{{Str::limit($article->title, 60, ' ...')}}</h2>
                        </a>
                        <p class="introduction">
                            {{Str::limit($article->introduction, 100, ' ...')}}
                        </p>
                    </div>
                </article>
            @endforeach

        @endif

    </div>

    <div class="links-paginate">
        {{$articles->links()}}
    </div>

@endsection
