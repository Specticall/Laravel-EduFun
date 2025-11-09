@extends("layout.index");

@section("content")
    <ul class="row authors">
        @foreach ($authors as $author)
            <li class="col-4 author">
                <img class="picture mb-4" src={{ $author->imageURL }} />
                <h2 class="mb-1">{{ $author->name }}</h2>
                <p class="text-secondary mt-0 mb-4">{{ $author->specialization }}</p>
                <a class="button" href="/authors/{{ $author->id }}">View Courses</a>
            </li>
        @endforeach
    </ul>
    <style>
        .authors {
            padding-block: 12rem;

            .author {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
            }

            .picture {
                width: 10rem;
                height: 10rem;
                background: gray;
                border-radius: 9999px;
            }
        }
    </style>
@endsection
