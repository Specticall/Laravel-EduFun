@extends("layout.index")

@section("content")
    <div class="course-detail">
        <img src={{ $course->imageURL }} alt="">
        <h1>{{ $course->name }}</h1>
        <p class="text-secondary">{{ $course->created_at->format("D Y M") }} | {{ $course->author }}</p>
        <p class="text-secondary">{{ $course->description }}</p>
    </div>
    <style>
        .course-detail {
            width: 100%;
        }

        .course-detail img {
            margin-bottom: 2.5rem;

            width: 100%;
            height: 40rem;
            object-fit: cover;
        }
    </style>
@endsection
