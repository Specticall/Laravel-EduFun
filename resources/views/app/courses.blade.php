@extends("layout.index")

@section("content")
    <div class="px-4 mb-5" style="margin-top:2rem;">
        <h2>{{ $category }}</h2>
    </div>
    <ul class="row px-4">
        @foreach ($courses as $course)
            @include("components.course_card", ["course" => $course])
        @endforeach
    </ul>
@endsection
