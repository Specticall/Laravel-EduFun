@extends("layout.index")

@section("content")
    <section class="hero row">
        <div class="text-container col-6 d-flex justify-content-center flex-column">
            <div class="badge">
                <div class="dot"></div>
                Check Out Our New Courses
            </div>
            <h1 class="title">
                Learn Smarter, and Shape Your Future with EduFun.
            </h1>
            <p class="text-secondary subtitle">
                Experience modern learning that’s fun and designed to match your goals. EduFun helps you build
                real-world skills and confidence to keep you motivated.
            </p>
            <a class="button" href="/authors">Get Started</a>
        </div>
        <div class="col-6">
            <img src="https://images.unsplash.com/photo-1513258496099-48168024aec0?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1470"
                alt="" class="w-full img">
        </div>
    </section>
    <style>
        .hero {
            height: 50rem;

            .button {
                width: 12rem;
                margin-top: 2rem;
            }

            .badge {
                display: flex;
                gap: 0.5rem;
                align-items: center;
                border: 1px solid #eeeeee;
                border-radius: 9999px;
                padding: 0.5rem 1rem;
                color: black;
                width: fit-content;
                font-weight: 400;
                margin-bottom: 1.5rem;

                .dot {
                    background: rgb(43, 31, 255);
                    width: 0.5rem;
                    height: 0.5rem;
                    border-radius: 100%;
                }

            }


            .img {
                height: 100%;
                width: 100%;
                object-fit: cover;
                object-position: left;
            }

            .title {
                font-size: 3.5rem;
                letter-spacing: -2%;
            }

            .text-container {
                padding-block: 8rem;
                max-width: 900px;

                .subtitle {
                    margin-top: 1.5rem;
                    line-height: 170%;
                    max-width: 40rem;
                }
            }
        }
    </style>
@endsection
