@extends("layout.index")

@section("content")
    <div class="my-4 mb-5">
        <h2 class="mb-1">{{ $author->name }}</h2>
        <p class="text-secondary mt-0">{{ $author->specialization }}</p>
    </div>
    <div class="row">
        @foreach ($courses as $course)
            @include("components.course_card", ["course" => $course])
        @endforeach
    </div>
@endsection
