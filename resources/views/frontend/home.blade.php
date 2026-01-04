@extends('frontend.app')
@section('content')

{{--<section id="colorlib-hero" class="js-fullheight" data-section="home">--}}
{{--    <div class="flexslider js-fullheight">--}}
{{--        <ul class="slides">--}}
{{--        <li style="background-color: #E9F0E1">--}}
{{--            <div class="overlay"></div>--}}
{{--            <div class="container-fluid">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-md-6 col-md-offset-3 col-md-pull-3 col-sm-12 col-xs-12 js-fullheight slider-text">--}}
{{--                        <div class="slider-text-inner js-fullheight">--}}
{{--                            <div class="">--}}
{{--                                <h1>Hi! I'm <br>{{$user->name}}</h1>--}}
{{--                                    <p><a class="btn btn-primary btn-learn" href="{{ asset($user->cv_path) }}" target="_blank">Download CV <i class="icon-download4"></i></a></p>--}}
{{--                                <p><a class="btn btn-primary btn-learn" href="{{ asset($user->resume_path) }}" target="_blank">Download Resume <i class="icon-download4"></i></a></p>--}}
{{--                                </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </li>--}}
{{--        </ul>--}}
{{--    </div>--}}
{{--</section>--}}

<section id="colorlib-hero"  data-section="home">
    <div class="flexslider">
        <ul class="slides">
            <li style="background-color: #E9F0E1">
                <div class="overlay"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 col-md-offset-3 col-md-pull-3 col-sm-12 col-xs-12 slider-text">
                            <div class="slider-text-inner ">
                                <div class="">
                                    <h1>Hi! I'm <br>{{$user->name}}</h1>
                                    <p><a class="btn btn-primary btn-learn" href="{{ asset($user->cv_path) }}" target="_blank">Download CV <i class="icon-download4"></i></a></p>
                                    <p><a class="btn btn-primary btn-learn" href="{{ asset($user->resume_path) }}" target="_blank">Download Resume <i class="icon-download4"></i></a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>





<section class="colorlib-about" data-section="about">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-12">
                <div class="row row-bottom-padded-sm animate-box" data-animate-effect="fadeInLeft">
                    <div class="col-md-12">
                        <div class="about-desc">
                            <span class="heading-meta">About Us</span>
                            <h2 class="colorlib-heading">Who Am I?</h2>
                            <p><strong>Hi I'm {{$user->name}}</strong> {{ $user->details }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="colorlib-services" data-section="services">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">What I do?</span>
                <h2 class="colorlib-heading">Here are some of my expertise</h2>
            </div>
        </div>
        <div class="row row-pt-md">
            @foreach($services as $service)
            <div class="col-md-4 text-center animate-box h-100">
                <div class="services color-1">
                    <span class="icon">
                       <img style="height: 50px; width: 50px;" src="{{asset('images/service/'. $service->image )}}">
                    </span>
                    <div class="desc">
                        <h3>{{$service->title}}</h3>
                        <p>{{$service->details}}</p>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>

<section class="colorlib-skills" data-section="skills">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">My Specialty</span>
                <h2 class="colorlib-heading animate-box">My Skills</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 animate-box" data-animate-effect="fadeInLeft">
                <p>I specialize in building modern, responsive, and scalable web applications using the latest technologies.
                    My expertise covers both frontend and backend development, with strong knowledge of frameworks like Laravel and Vue.js.
                    I focus on writing clean, maintainable code and delivering projects with high performance and user-friendly design.</p>
            </div>
            @foreach($skills as $skill)
                <div class="col-md-6 animate-box" data-animate-effect="fadeInLeft">
                    <div class="progress-wrap">
                        <h3>{{ $skill->name }}</h3>
                        <div class="progress">
                            <div
                                class="progress-bar"
                                role="progressbar"
                                aria-valuenow="{{ (int) filter_var($skill->skill_performance, FILTER_SANITIZE_NUMBER_INT) }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                style="width: {{ $skill->skill_performance }}; background-color: {{ $skill->color_code }};">

                                <span>{{ $skill->skill_performance }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach


        </div>
    </div>
</section>

<section class="colorlib-education" data-section="education">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">Education</span>
                <h2 class="colorlib-heading animate-box">Education</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 animate-box" data-animate-effect="fadeInLeft">
                <div class="fancy-collapse-panel">
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                        @foreach($educations as $key => $education)
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="heading{{ $key }}">
                                    <h4 class="panel-title">
                                        <a class="collapsed"
                                           data-toggle="collapse"
                                           data-parent="#accordion"
                                           href="#collapse{{ $key }}"
                                           aria-expanded="false"
                                           aria-controls="collapse{{ $key }}">
                                            {{ $education->degree_name }}
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapse{{ $key }}"
                                     class="panel-collapse collapse"
                                     role="tabpanel"
                                     aria-labelledby="heading{{ $key }}">
                                    <div class="panel-body">
                                        <p>{{ $education->department ?? 'No details available.' }}</p>
                                        <ul>
                                            <li>Institute: {{ $education->institute_name ?? 'N/A' }}</li>
                                            <li>Result: {{ $education->result ?? 'N/A' }}</li>
                                            <li>Year: {{ $education->passing_year ?? 'N/A' }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="colorlib-experience" data-section="experience">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">Experience</span>
                <h2 class="colorlib-heading animate-box">Work Experience</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="timeline-centered">

                    @foreach($experiences as $key => $experience)
                        <article class="timeline-entry animate-box"
                                 data-animate-effect="{{ $loop->iteration % 2 == 0 ? 'fadeInRight' : 'fadeInLeft' }}">
                            <div class="timeline-entry-inner">

                                {{-- Dynamic color cycle --}}
                                <div class="timeline-icon color-{{ ($key % 6) + 1 }}">
                                    <i class="icon-pen2"></i>
                                </div>

                                <div class="timeline-label">
                                    <h2>
                                        <a href="#">{{ $experience->designation }}</a>
                                        <span>{{ $experience->start_date }} - {{ $experience->end_date ?? 'Present' }}</span>
                                    </h2>
                                    <h4 class="text-muted">{{ $experience->organization_name }}</h4>
                                    <p>{{ $experience->details }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    {{-- Ending circle --}}
                    <article class="timeline-entry begin animate-box" data-animate-effect="fadeInBottom">
                        <div class="timeline-entry-inner">
                            <div class="timeline-icon color-none"></div>
                        </div>
                    </article>

                </div>
            </div>
        </div>
    </div>
</section>



<section class="colorlib-blog" data-section="work">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">Read</span>
                <h2 class="colorlib-heading">Recent Work</h2>
            </div>
        </div>
        <div class="row">
            @foreach($projects as $project)
            <div class="col-md-4 col-sm-6 animate-box" data-animate-effect="fadeInLeft">
                <div class="blog-entry">
                    <a target="_blank" href="{{$project->project_link}}" class="blog-img"><img src="{{ asset('images/project/' . $project->image) }}"  class="img-responsive" alt="HTML5 Bootstrap Template by colorlib.com"></a>
                    <div class="desc">
                        <h3><a target="_blank" href="{{$project->project_link}}">{{$project->title}}</a></h3>
                        <p>{{ Str::limit($project->details, 50) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row">
            <div class="col-md-12 animate-box">
                <p><a href="#" class="btn btn-primary btn-lg btn-load-more">Load more <i class="icon-reload"></i></a></p>
            </div>
        </div>
    </div>
</section>

<section class="colorlib-contact" data-section="contact">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">Get in Touch</span>
                <h2 class="colorlib-heading">Contact</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-5">
                <div class="colorlib-feature colorlib-feature-sm animate-box" data-animate-effect="fadeInLeft">
                    <div class="colorlib-icon">
                        <i class="icon-globe-outline"></i>
                    </div>
                    <div class="colorlib-text">
                        <p><a href="#">{{$user->email}}</a></p>
                    </div>
                </div>

                <div class="colorlib-feature colorlib-feature-sm animate-box" data-animate-effect="fadeInLeft">
                    <div class="colorlib-icon">
                        <i class="icon-map"></i>
                    </div>
                    <div class="colorlib-text">
                        <p>{{$user->address}}</p>
                    </div>
                </div>

                <div class="colorlib-feature colorlib-feature-sm animate-box" data-animate-effect="fadeInLeft">
                    <div class="colorlib-icon">
                        <i class="icon-phone"></i>
                    </div>
                    <div class="colorlib-text">
                        <p><a href="tel://">+88{{$user->phone}}</a></p>
                    </div>
                </div>
            </div>
            <div class="col-md-7 col-md-push-1">
                <div class="row">
                    <div class="col-md-10 col-md-offset-1 col-md-pull-1 animate-box" data-animate-effect="fadeInRight">
                        <form action="">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Email">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Subject">
                            </div>
                            <div class="form-group">
                                <textarea name="" id="message" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
                            </div>
                            <div class="form-group">
                                <input type="submit" class="btn btn-primary btn-send-message" value="Send Message">
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
