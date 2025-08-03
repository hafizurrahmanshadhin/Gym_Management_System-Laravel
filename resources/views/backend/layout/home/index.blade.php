@extends('backend.app')


{{-- Title --}}
@section('title')
    Dashboard
@endsection

@section('content')
    <div class="container-xl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-4 col-md-4 order-1">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <circle cx="12" cy="6" r="4" stroke="#24c22e"
                                                    stroke-width="1.5"></circle>
                                                <path
                                                    d="M19.9975 18C20 17.8358 20 17.669 20 17.5C20 15.0147 16.4183 13 12 13C7.58172 13 4 15.0147 4 17.5C4 19.9853 4 22 12 22C14.231 22 15.8398 21.8433 17 21.5634"
                                                    stroke="#24c22e" stroke-width="1.5" stroke-linecap="round"></path>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                                <span class="fw-medium d-block mb-1">Users</span>
                                <h3 class="card-title mb-2">{{ $data['user'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            viewBox="0 0 512 512" xml:space="preserve" fill="#000000">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <style type="text/css">
                                                    .st0 {
                                                        fill: #da4444;
                                                    }
                                                </style>
                                                <g>
                                                    <path class="st0"
                                                        d="M188.858,102.634c26.588,10.645,56.793-2.287,67.428-28.874C266.941,47.171,254,16.966,227.411,6.33 c-26.597-10.654-56.782,2.278-67.438,28.876C149.339,61.794,162.251,91.98,188.858,102.634z">
                                                    </path>
                                                    <path class="st0"
                                                        d="M502.664,130.434L433.106,13.819c-5.298-9.872-16.011-14.946-26.5-13.607c-0.245,0.02-0.489,0.078-0.723,0.098 c-0.773,0.127-1.555,0.294-2.326,0.479c-0.46,0.127-0.929,0.225-1.378,0.371c-1.604,0.5-3.177,1.144-4.702,1.965 c-2.835,1.526-6.031,3.618-8.045,5.905l-76.508,59.256l-55.668,42.775c-23.382,15.122-41.496,14.389-62.58,9.56L30.582,74.052 C19.918,70.836,8.647,76.877,5.441,87.551c-3.206,10.664,2.834,21.935,13.509,25.151l156.39,60.624 c6.882,2.014,18.445,18.456,26.362,27.233c11.564,12.864,55.62,78.493,159.9,80.839c6.402,0.147,7.996,1.76,8.788,6.159 l19.677,200.758c0,13.078,10.606,23.684,23.685,23.684c13.069,0,23.684-10.606,23.684-23.684c0,0,2.336-257.004,2.63-261.383 c0.352-5.386,3.734-8.445,8.524-12.707c0,0,40.244-39.609,40.947-40.068C509.81,160.736,510.768,143.748,502.664,130.434z M372.159,181.245c-4.887,3.538-22.59,6.95-29.863,6.822c-42.638-0.684-46.294-35.238-33.401-48.132l35.913-33.723l51.622-47.438 l36.188,74.955L372.159,181.245z">
                                                    </path>
                                                </g>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                                <span class="fw-medium d-block mb-1">Trainers</span>
                                <h3 class="card-title mb-2">{{ $data['trainer'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 order-1">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M15 14.25C13.3431 14.25 12 15.5931 12 17.25C12 18.9069 13.3431 20.25 15 20.25C16.6569 20.25 18 18.9069 18 17.25C18 15.5931 16.6569 14.25 15 14.25ZM10.5 17.25C10.5 14.7647 12.5147 12.75 15 12.75C17.4853 12.75 19.5 14.7647 19.5 17.25C19.5 19.7353 17.4853 21.75 15 21.75C12.5147 21.75 10.5 19.7353 10.5 17.25Z"
                                                    fill="#1505c7"></path>
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M15.75 8.25H8.25V6.75H15.75V8.25Z" fill="#1505c7"></path>
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M15.75 11.25H8.25V9.75H15.75V11.25Z" fill="#1505c7"></path>
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M5.25 3H16.0607L18.75 5.68934V12H17.25V6.31066L15.4393 4.5H6.75V19.5H9.75V21H5.25V3Z"
                                                    fill="#1505c7"></path>
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M9.75 14.25H8.25V12.75H9.75V14.25Z" fill="#1505c7"></path>
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M13.5791 16.0854L14.9207 15.4146L15.4634 16.5H16.4999V18H14.5364L13.5791 16.0854Z"
                                                    fill="#1505c7"></path>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                                <span class="fw-medium d-block mb-1">Tetimonials</span>
                                <h3 class="card-title mb-2">{{ $data['testimonial'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <svg fill="#b10606" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 362 362"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" enable-background="new 0 0 362 362"
                                            stroke="#b10606">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g>
                                                    <path
                                                        d="m214,266h-204c-5.523,0-10,4.477-10,10v64c0,5.523 4.477,10 10,10h204c5.522,0 10-4.477 10-10v-64c0-5.523-4.478-10-10-10zm-10,64h-184v-44h184v44z">
                                                    </path>
                                                    <path
                                                        d="m352,12h-342c-5.523,0-10,4.477-10,10v64c0,5.523 4.477,10 10,10h342c5.522,0 10-4.477 10-10v-64c0-5.523-4.478-10-10-10zm-10,64h-322v-44h322v44z">
                                                    </path>
                                                    <path
                                                        d="m352,109.25h-204c-5.523,0-10,4.477-10,10v122.75c0,5.523 4.477,10 10,10h204c5.522,0 10-4.477 10-10v-122.75c0-5.523-4.478-10-10-10zm-10,122.75h-184v-102.75h184v102.75z">
                                                    </path>
                                                    <path
                                                        d="M10,252h98.436c5.523,0,10-4.477,10-10V119.25c0-5.523-4.477-10-10-10H10c-5.523,0-10,4.477-10,10V242 C0,247.523,4.477,252,10,252z M20,129.25h78.436V232H20V129.25z">
                                                    </path>
                                                    <path
                                                        d="m352,266h-102c-5.522,0-10,4.477-10,10v64c0,5.523 4.478,10 10,10h102c5.522,0 10-4.477 10-10v-64c0-5.523-4.478-10-10-10zm-10,64h-82v-44h82v44z">
                                                    </path>
                                                    <path
                                                        d="m179,172.625h142c5.522,0 10-4.477 10-10s-4.478-10-10-10h-142c-5.523,0-10,4.477-10,10s4.477,10 10,10z">
                                                    </path>
                                                    <path
                                                        d="m179,208.625h142c5.522,0 10-4.477 10-10s-4.478-10-10-10h-142c-5.523,0-10,4.477-10,10s4.477,10 10,10z">
                                                    </path>
                                                    <path
                                                        d="m83.967,155.876c-3.905-3.905-10.237-3.905-14.143,0l-10.606,10.606-10.606-10.606c-3.905-3.905-10.237-3.905-14.143,0s-3.905,10.237 0,14.143l10.606,10.606-10.606,10.606c-3.905,3.905-3.905,10.237 0,14.143 1.953,1.953 4.512,2.929 7.071,2.929s5.119-0.976 7.071-2.929l10.606-10.606 10.606,10.606c1.953,1.953 4.512,2.929 7.071,2.929s5.119-0.976 7.071-2.929c3.905-3.905 3.905-10.237 0-14.143l-10.605-10.606 10.606-10.606c3.906-3.906 3.906-10.238 0.001-14.143z">
                                                    </path>
                                                </g>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                                <span class="fw-medium d-block mb-1">Dynamic Pages</span>
                                <h3 class="card-title mb-2">{{ $data['pages'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 order-1">
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between flex-sm-row flex-column gap-3"
                                    style="position: relative;">
                                    <div class="d-flex flex-sm-column flex-row align-items-start justify-content-between">
                                        <div class="card-title">
                                            <svg fill="#77e458" height="43px" width="40px" version="1.1"
                                                id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="-49 -49 588.00 588.00"
                                                xml:space="preserve" stroke="#77e458"
                                                transform="matrix(1, 0, 0, 1, 0, 0)rotate(0)">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                    stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <g>
                                                        <path
                                                            d="M84.765,454.31h66.17V280.967h-66.17V454.31z M100.077,296.28h35.545v142.717h-35.545V296.28z">
                                                        </path>
                                                        <path
                                                            d="M66.17,345.589H0v108.72h66.17V345.589z M50.857,438.997H15.313v-78.095h35.545V438.997z">
                                                        </path>
                                                        <path
                                                            d="M169.529,454.31h66.17V193.16h-66.17V454.31z M184.842,208.472h35.545v230.525h-35.545V208.472z">
                                                        </path>
                                                        <path
                                                            d="M254.294,454.31h66.17V35.13h-66.17V454.31z M269.606,50.442h35.545v388.555h-35.545V50.442z">
                                                        </path>
                                                        <path
                                                            d="M405.235,454.31V116.612h-66.177V454.31H405.235z M354.371,131.924h35.552v307.073h-35.552V131.924z">
                                                        </path>
                                                        <path
                                                            d="M423.823,454.87H490V246.409h-66.177V454.87z M439.135,261.722h35.552v177.836h-35.552V261.722z">
                                                        </path>
                                                    </g>
                                                </g>
                                            </svg>
                                            <h5 class="text-nowrap mb-2">Subscribes</h5>
                                        </div>
                                        <div class="mt-sm-auto">
                                            <h3 class="mb-0">{{ $data['subscribes'] }}</h3>
                                        </div>
                                    </div>
                                    <div id="profileReportChart" style="min-height: 80px;">
                                        <div id="apexchartszefqldpc"
                                            class="apexcharts-canvas apexchartszefqldpc apexcharts-theme-light"
                                            style="width: 260px; height: 80px;"><svg id="SvgjsSvg3887" width="260"
                                                height="80" xmlns="http://www.w3.org/2000/svg" version="1.1"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev"
                                                class="apexcharts-svg" xmlns:data="ApexChartsNS"
                                                transform="translate(0, 0)" style="background: transparent;">
                                                <g id="SvgjsG3889" class="apexcharts-inner apexcharts-graphical"
                                                    transform="translate(0, 0)">
                                                    <defs id="SvgjsDefs3888">
                                                        <clipPath id="gridRectMaskzefqldpc">
                                                            <rect id="SvgjsRect3894" width="261" height="85"
                                                                x="-4.5" y="-2.5" rx="0" ry="0"
                                                                opacity="1" stroke-width="0" stroke="none"
                                                                stroke-dasharray="0" fill="#fff"></rect>
                                                        </clipPath>
                                                        <clipPath id="forecastMaskzefqldpc"></clipPath>
                                                        <clipPath id="nonForecastMaskzefqldpc"></clipPath>
                                                        <clipPath id="gridRectMarkerMaskzefqldpc">
                                                            <rect id="SvgjsRect3895" width="256" height="84" x="-2"
                                                                y="-2" rx="0" ry="0" opacity="1"
                                                                stroke-width="0" stroke="none" stroke-dasharray="0"
                                                                fill="#fff"></rect>
                                                        </clipPath>
                                                        <filter id="SvgjsFilter3901" filterUnits="userSpaceOnUse"
                                                            width="200%" height="200%" x="-50%" y="-50%">
                                                            <feFlood id="SvgjsFeFlood3902" flood-color="#ffab00"
                                                                flood-opacity="0.15" result="SvgjsFeFlood3902Out"
                                                                in="SourceGraphic"></feFlood>
                                                            <feComposite id="SvgjsFeComposite3903"
                                                                in="SvgjsFeFlood3902Out" in2="SourceAlpha" operator="in"
                                                                result="SvgjsFeComposite3903Out"></feComposite>
                                                            <feOffset id="SvgjsFeOffset3904" dx="5"
                                                                dy="10" result="SvgjsFeOffset3904Out"
                                                                in="SvgjsFeComposite3903Out"></feOffset>
                                                            <feGaussianBlur id="SvgjsFeGaussianBlur3905" stdDeviation="3 "
                                                                result="SvgjsFeGaussianBlur3905Out"
                                                                in="SvgjsFeOffset3904Out"></feGaussianBlur>
                                                            <feMerge id="SvgjsFeMerge3906" result="SvgjsFeMerge3906Out"
                                                                in="SourceGraphic">
                                                                <feMergeNode id="SvgjsFeMergeNode3907"
                                                                    in="SvgjsFeGaussianBlur3905Out"></feMergeNode>
                                                                <feMergeNode id="SvgjsFeMergeNode3908"
                                                                    in="[object Arguments]"></feMergeNode>
                                                            </feMerge>
                                                            <feBlend id="SvgjsFeBlend3909" in="SourceGraphic"
                                                                in2="SvgjsFeMerge3906Out" mode="normal"
                                                                result="SvgjsFeBlend3909Out"></feBlend>
                                                        </filter>
                                                    </defs>
                                                    <line id="SvgjsLine3893" x1="0" y1="0"
                                                        x2="0" y2="80" stroke="#b6b6b6"
                                                        stroke-dasharray="3" stroke-linecap="butt"
                                                        class="apexcharts-xcrosshairs" x="0" y="0" width="1"
                                                        height="80" fill="#b1b9c4" filter="none" fill-opacity="0.9"
                                                        stroke-width="1"></line>
                                                    <g id="SvgjsG3910" class="apexcharts-xaxis"
                                                        transform="translate(0, 0)">
                                                        <g id="SvgjsG3911" class="apexcharts-xaxis-texts-g"
                                                            transform="translate(0, -4)"></g>
                                                    </g>
                                                    <g id="SvgjsG3919" class="apexcharts-grid">
                                                        <g id="SvgjsG3920" class="apexcharts-gridlines-horizontal"
                                                            style="display: none;">
                                                            <line id="SvgjsLine3922" x1="0" y1="0"
                                                                x2="252" y2="0" stroke="#e0e0e0"
                                                                stroke-dasharray="0" stroke-linecap="butt"
                                                                class="apexcharts-gridline"></line>
                                                            <line id="SvgjsLine3923" x1="0" y1="20"
                                                                x2="252" y2="20" stroke="#e0e0e0"
                                                                stroke-dasharray="0" stroke-linecap="butt"
                                                                class="apexcharts-gridline"></line>
                                                            <line id="SvgjsLine3924" x1="0" y1="40"
                                                                x2="252" y2="40" stroke="#e0e0e0"
                                                                stroke-dasharray="0" stroke-linecap="butt"
                                                                class="apexcharts-gridline"></line>
                                                            <line id="SvgjsLine3925" x1="0" y1="60"
                                                                x2="252" y2="60" stroke="#e0e0e0"
                                                                stroke-dasharray="0" stroke-linecap="butt"
                                                                class="apexcharts-gridline"></line>
                                                            <line id="SvgjsLine3926" x1="0" y1="80"
                                                                x2="252" y2="80" stroke="#e0e0e0"
                                                                stroke-dasharray="0" stroke-linecap="butt"
                                                                class="apexcharts-gridline"></line>
                                                        </g>
                                                        <g id="SvgjsG3921" class="apexcharts-gridlines-vertical"
                                                            style="display: none;"></g>
                                                        <line id="SvgjsLine3928" x1="0" y1="80"
                                                            x2="252" y2="80" stroke="transparent"
                                                            stroke-dasharray="0" stroke-linecap="butt"></line>
                                                        <line id="SvgjsLine3927" x1="0" y1="1"
                                                            x2="0" y2="80" stroke="transparent"
                                                            stroke-dasharray="0" stroke-linecap="butt"></line>
                                                    </g>
                                                    <g id="SvgjsG3896"
                                                        class="apexcharts-line-series apexcharts-plot-series">
                                                        <g id="SvgjsG3897" class="apexcharts-series"
                                                            seriesName="seriesx1" data:longestSeries="true"
                                                            rel="1" data:realIndex="0">
                                                            <path id="SvgjsPath3900"
                                                                d="M 0 76C 17.64 76 32.760000000000005 12 50.400000000000006 12C 68.04 12 83.16000000000001 62 100.80000000000001 62C 118.44000000000001 62 133.56 22 151.20000000000002 22C 168.84000000000003 22 183.96000000000004 38 201.60000000000002 38C 219.24 38 234.36 6 252 6"
                                                                fill="none" fill-opacity="1"
                                                                stroke="rgba(255,171,0,0.85)" stroke-opacity="1"
                                                                stroke-linecap="butt" stroke-width="5"
                                                                stroke-dasharray="0" class="apexcharts-line"
                                                                index="0" clip-path="url(#gridRectMaskzefqldpc)"
                                                                filter="url(#SvgjsFilter3901)"
                                                                pathTo="M 0 76C 17.64 76 32.760000000000005 12 50.400000000000006 12C 68.04 12 83.16000000000001 62 100.80000000000001 62C 118.44000000000001 62 133.56 22 151.20000000000002 22C 168.84000000000003 22 183.96000000000004 38 201.60000000000002 38C 219.24 38 234.36 6 252 6"
                                                                pathFrom="M -1 120L -1 120L 50.400000000000006 120L 100.80000000000001 120L 151.20000000000002 120L 201.60000000000002 120L 252 120">
                                                            </path>
                                                            <g id="SvgjsG3898" class="apexcharts-series-markers-wrap"
                                                                data:realIndex="0">
                                                                <g class="apexcharts-series-markers">
                                                                    <circle id="SvgjsCircle3934" r="0" cx="0"
                                                                        cy="0"
                                                                        class="apexcharts-marker whq0951gy no-pointer-events"
                                                                        stroke="#ffffff" fill="#ffab00" fill-opacity="1"
                                                                        stroke-width="2" stroke-opacity="0.9"
                                                                        default-marker-size="0"></circle>
                                                                </g>
                                                            </g>
                                                        </g>
                                                        <g id="SvgjsG3899" class="apexcharts-datalabels"
                                                            data:realIndex="0"></g>
                                                    </g>
                                                    <line id="SvgjsLine3929" x1="0" y1="0"
                                                        x2="252" y2="0" stroke="#b6b6b6"
                                                        stroke-dasharray="0" stroke-width="1" stroke-linecap="butt"
                                                        class="apexcharts-ycrosshairs"></line>
                                                    <line id="SvgjsLine3930" x1="0" y1="0"
                                                        x2="252" y2="0" stroke-dasharray="0"
                                                        stroke-width="0" stroke-linecap="butt"
                                                        class="apexcharts-ycrosshairs-hidden"></line>
                                                    <g id="SvgjsG3931" class="apexcharts-yaxis-annotations"></g>
                                                    <g id="SvgjsG3932" class="apexcharts-xaxis-annotations"></g>
                                                    <g id="SvgjsG3933" class="apexcharts-point-annotations"></g>
                                                </g>
                                                <rect id="SvgjsRect3892" width="0" height="0" x="0" y="0"
                                                    rx="0" ry="0" opacity="1" stroke-width="0"
                                                    stroke="none" stroke-dasharray="0" fill="#fefefe"></rect>
                                                <g id="SvgjsG3918" class="apexcharts-yaxis" rel="0"
                                                    transform="translate(-18, 0)"></g>
                                                <g id="SvgjsG3890" class="apexcharts-annotations"></g>
                                            </svg>
                                            <div class="apexcharts-legend" style="max-height: 40px;"></div>
                                            <div class="apexcharts-tooltip apexcharts-theme-light">
                                                <div class="apexcharts-tooltip-title"
                                                    style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                                </div>
                                                <div class="apexcharts-tooltip-series-group" style="order: 1;"><span
                                                        class="apexcharts-tooltip-marker"
                                                        style="background-color: rgb(255, 171, 0);"></span>
                                                    <div class="apexcharts-tooltip-text"
                                                        style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                                        <div class="apexcharts-tooltip-y-group"><span
                                                                class="apexcharts-tooltip-text-y-label"></span><span
                                                                class="apexcharts-tooltip-text-y-value"></span></div>
                                                        <div class="apexcharts-tooltip-goals-group"><span
                                                                class="apexcharts-tooltip-text-goals-label"></span><span
                                                                class="apexcharts-tooltip-text-goals-value"></span></div>
                                                        <div class="apexcharts-tooltip-z-group"><span
                                                                class="apexcharts-tooltip-text-z-label"></span><span
                                                                class="apexcharts-tooltip-text-z-value"></span></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                                <div class="apexcharts-yaxistooltip-text"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="resize-triggers">
                                        <div class="expand-trigger">
                                            <div style="width: 398px; height: 150px;"></div>
                                        </div>
                                        <div class="contract-trigger"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 order-2 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0 me-2">Consultation List</h5>
                        <div class="dropdown">
                            <h5 class="card-title m-0 me-2">Total<span
                                    style="margin-left: 10px;">{{ $data['consultation'] }}</span></h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            @foreach ($data['consultations'] as $data['consultation'])
                                <li class="d-flex mb-4 pb-1">
                                    <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                        <div class="me-2">
                                            <small class="text-muted d-block mb-1">User name</small>
                                            <h6 class="mb-0">{{ $data['consultation']->user->first_name }}
                                                <span>{{ $data['consultation']->user->last_name }}</span>
                                            </h6>
                                        </div>
                                        <div class="user-progress d-flex align-items-center gap-1">
                                            <h6 class="mb-0">{{ $data['consultation']->consultation_date }}</h6>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 order-1">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                            stroke="#675914">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path opacity="0.5"
                                                    d="M12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22Z"
                                                    fill="#ffffff"></path>
                                                <path
                                                    d="M12 7.75C11.3787 7.75 10.875 8.25368 10.875 8.875C10.875 9.28921 10.5392 9.625 10.125 9.625C9.71079 9.625 9.375 9.28921 9.375 8.875C9.375 7.42525 10.5503 6.25 12 6.25C13.4497 6.25 14.625 7.42525 14.625 8.875C14.625 9.58584 14.3415 10.232 13.883 10.704C13.7907 10.7989 13.7027 10.8869 13.6187 10.9708C13.4029 11.1864 13.2138 11.3753 13.0479 11.5885C12.8289 11.8699 12.75 12.0768 12.75 12.25V13C12.75 13.4142 12.4142 13.75 12 13.75C11.5858 13.75 11.25 13.4142 11.25 13V12.25C11.25 11.5948 11.555 11.0644 11.8642 10.6672C12.0929 10.3733 12.3804 10.0863 12.6138 9.85346C12.6842 9.78321 12.7496 9.71789 12.807 9.65877C13.0046 9.45543 13.125 9.18004 13.125 8.875C13.125 8.25368 12.6213 7.75 12 7.75Z"
                                                    fill="#ffffff"></path>
                                                <path
                                                    d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z"
                                                    fill="#ffffff"></path>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                                <span class="fw-medium d-block mb-1">Questions</span>
                                <h3 class="card-title mb-2">{{ $data['question'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <svg fill="#1230ca" viewBox="0 0 32 32" version="1.1"
                                            xmlns="http://www.w3.org/2000/svg" stroke="#1230ca">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <title>bucket</title>
                                                <path
                                                    d="M28 12.75h-24c-0.69 0-1.25 0.56-1.25 1.25s0.56 1.25 1.25 1.25v0h1.417l3.267 15.016c0.127 0.567 0.625 0.984 1.222 0.984h12.188c0.596-0 1.094-0.418 1.219-0.976l0.002-0.008 3.268-15.016h1.417c0.69 0 1.25-0.56 1.25-1.25s-0.56-1.25-1.25-1.25v0zM21.086 28.75h-10.173l-2.937-13.5h16.049zM6.778 11.252h0.002c0.69-0 1.249-0.559 1.25-1.248v-0c-0.002-0.055-0.003-0.12-0.003-0.185 0-2.317 1.283-4.335 3.178-5.38l0.032-0.016c1.347-0.734 2.951-1.166 4.655-1.166 1.712 0 3.322 0.435 4.725 1.201l-0.052-0.026c1.913 1.059 3.187 3.066 3.187 5.37 0 0.070-0.001 0.139-0.003 0.208l0-0.010c0 0 0 0.001 0 0.001 0 0.69 0.558 1.249 1.248 1.251h0.002c0 0 0 0 0 0 0.69 0 1.249-0.559 1.25-1.248v-0c0.002-0.063 0.003-0.137 0.003-0.211 0-3.221-1.77-6.028-4.391-7.501l-0.043-0.022c-1.711-0.953-3.753-1.514-5.927-1.514-2.163 0-4.197 0.556-5.965 1.532l0.064-0.032c-2.68 1.498-4.462 4.318-4.462 7.554 0 0.067 0.001 0.133 0.002 0.2l-0-0.010c0 0 0 0.001 0 0.001 0 0.69 0.558 1.249 1.248 1.251h0z">
                                                </path>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                                <span class="fw-medium d-block mb-1">Products</span>
                                <h3 class="card-title mb-2">{{ $data['product'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
