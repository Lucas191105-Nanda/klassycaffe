<section class="section" id="offers">
    <div class="container">
            <div class="row">
                <div class="col-lg-4 offset-lg-4 text-center">
                    <div class="section-heading">
                        <h6>Klassy Week</h6>
                        <h2>This Week’s Special Meal Offers</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="row" id="tabs">
                        <div class="col-lg-12">
                            <div class="heading-tabs">
                                <div class="row">
                                    <div class="col-lg-6 offset-lg-3">
                                        <ul>
                                          <li><a href='#tabs-1'><img src="assets/images/tab-icon-01.png" alt="">Breakfast</a></li>
                                          <li><a href='#tabs-2'><img src="assets/images/tab-icon-02.png" alt="">Lunch</a></a></li>
                                          <li><a href='#tabs-3'><img src="assets/images/tab-icon-03.png" alt="">Dinner</a></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <section class='tabs-content'>
                                <article id='tabs-1'>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="left-list">
                                                    @php
                                                        $count = 0;
                                                    @endphp

                                                    @foreach($data3 as $data)
                                                        @if($data->time == 'breakfast')
                                                            @php
                                                                $count++;
                                                            @endphp

                                                            @if($count <= 3)
                                                                <div class="col-lg-12">
                                                                    <div class="tab-item">
                                                                        <img src="/weeklyimage/{{$data->image}}" alt="">
                                                                        <h4>{{$data->foodname}}</h4>
                                                                        <p>{{$data->description}}</p>
                                                                        <div class="price">
                                                                            <h6>${{$data->price}}</h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="right-list">
                                                    @php
                                                        $breakfastCount = 0;
                                                    @endphp

                                                    @foreach($data3 as $data)

                                                        @if($data->time == 'breakfast')
                                                            @php
                                                                $breakfastCount++;
                                                            @endphp
                                                            @if($breakfastCount > 3)
                                                                <div class="col-lg-12">
                                                                    <div class="tab-item">
                                                                        <img src="/weeklyimage/{{$data->image}}" alt="">
                                                                        <h4>{{$data->foodname}}</h4>
                                                                        <p>{{$data->description}}</p>
                                                                        <div class="price">
                                                                            <h6>${{$data->price}}</h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </article>  
                                <article id='tabs-2'>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="left-list">
                                                    @php
                                                        $count = 0;
                                                    @endphp

                                                    @foreach($data3 as $data)

                                                        @if($data->time == 'lunch')
                                                            @php
                                                                $count++;
                                                            @endphp

                                                            @if($count <= 3)
                                                                <div class="col-lg-12">
                                                                    <div class="tab-item">
                                                                        <img src="/weeklyimage/{{$data->image}}" alt="">
                                                                        <h4>{{$data->foodname}}</h4>
                                                                        <p>{{$data->description}}</p>
                                                                        <div class="price">
                                                                            <h6>${{$data->price}}</h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="right-list">
                                                    @php
                                                        $lunchCount = 0;
                                                    @endphp

                                                    @foreach($data3 as $data)

                                                        @if($data->time == 'lunch')
                                                            @php
                                                                $lunchCount++;
                                                            @endphp
                                                            @if($lunchCount > 3)
                                                                <div class="col-lg-12">
                                                                    <div class="tab-item">
                                                                        <img src="/weeklyimage/{{$data->image}}" alt="">
                                                                        <h4>{{$data->foodname}}</h4>
                                                                        <p>{{$data->description}}</p>
                                                                        <div class="price">
                                                                            <h6>${{$data->price}}</h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </article>  
                                <article id='tabs-3'>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="left-list">
                                                    @php
                                                        $count = 0;
                                                    @endphp

                                                    @foreach($data3 as $data)
                                                        @if($data->time == 'dinner')
                                                            @php
                                                                $count++;
                                                            @endphp

                                                            @if($count <= 3)
                                                                <div class="col-lg-12">
                                                                    <div class="tab-item">
                                                                        <img src="/weeklyimage/{{$data->image}}" alt="">
                                                                        <h4>{{$data->foodname}}</h4>
                                                                        <p>{{$data->description}}</p>
                                                                        <div class="price">
                                                                            <h6>${{$data->price}}</h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="right-list">
                                                    @php
                                                        $dinnerCount = 0;
                                                    @endphp

                                                    @foreach($data3 as $data)

                                                        @if($data->time == 'dinner')
                                                            @php
                                                                $dinnerCount++;
                                                            @endphp
                                                            @if($dinnerCount > 3)
                                                                <div class="col-lg-12">
                                                                    <div class="tab-item">
                                                                        <img src="/weeklyimage/{{$data->image}}" alt="">
                                                                        <h4>{{$data->foodname}}</h4>
                                                                        <p>{{$data->description}}</p>
                                                                        <div class="price">
                                                                            <h6>${{$data->price}}</h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </article>   
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
