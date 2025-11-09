@extends("layout.index")

@section("content")
    <div class="about row">
        <div class="content col-6">
            <h1>About Edu Fun</h1>
            <p class="paragraph text-secondary">
                <span>
                    At EduFun, we believe learning should be more than just memorizing facts, it should be an inspiring
                    journey
                    toward growth and discovery. We’re dedicated to making education modern, accessible, and enjoyable for
                    learners of all ages and backgrounds.
                </span>
                <span>
                    Our platform combines expert-designed courses, interactive learning experiences, and real-world
                    applications
                    to help you develop practical skills that matter. Whether you’re exploring new interests or preparing
                    for
                    your future career, EduFun is here to guide you every step of the way.
                </span>
                <span>
                    We’re passionate about turning curiosity into confidence — helping you not just learn, but truly enjoy
                    the
                    process. With EduFun, education isn’t just something you do, it’s something you live.
                </span>
            </p>
        </div>
        <img class="col-6"
            src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1470"
            alt="">
    </div>
    <style>
        .about .content {
            padding-block: 8rem;
        }

        .about .paragraph {
            display: block;
            margin-top: 2rem;
        }

        .about .paragraph span {
            display: block;
            margin-bottom: 2rem;
        }

        .about img {
            object-fit: cover;
        }
    </style>
@endsection
