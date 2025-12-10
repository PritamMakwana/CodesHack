

@php
    $sliding_banner = element('sliding_banner.element');
    $notice = content('notice.content');
    $yourLinks = content('links.content');
@endphp
{{-- <div id="sliderBody">
    <!-- Sliding Banner -->
    <div class="section wallet-card-section pt-1">
        <div id="owl-demo" class="owl-carousel owl-theme mt-2">
            @foreach ($sliding_banner as $slid)
                <div class="item">
                    <img class="rounded-10px" src="{{asset('asset/theme3/images/sliding_banner/'. $slid->data->image)}}" alt="">
                </div>
            @endforeach
        </div>
    </div>
    <!-- Sliding Banner -->
</div> --}}


<div id="sliderBody">
<div class="section wallet-card-section pt-1">
    <div id="sliderCarosel" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner rounded-20px shadow-sm">

            @php $i=0; @endphp
            @forelse($sliding_banner as $item)
                @php
                    $actives = '';
                @endphp

                @if ($i == 0)
                    @php $actives = 'active';@endphp
                @endif
                @php $i=$i+1; @endphp

                <div class="carousel-item {{$actives}}">
                    <img class="d-block w-100" src="{{asset('asset/theme3/images/sliding_banner/'. $item->data->image)}}" alt="banner">
                </div>

            @empty
            @endforelse

        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#sliderCarosel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#sliderCarosel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        </a>
    </div>
</div>
</div>

<div class="container">
    <!-- Scroling Notice -->
    <div class="container mb-3">
        <div class="card mt-2">
            <div class="card-body py-0">
                <div class="row align-items-center">
                    <div class="bg-scroll-light col-auto px-0" style="border-radius: 20px; margin-left: -8px;">
                       {{-- <img src="https://cdn-icons-png.flaticon.com/128/7261/7261282.png" width="30px" height="30px" alt="">--}}
                         <img src="{{asset('asset/images/icons-3d/mike.png')}}" width="30px" height="30px" alt=""> 
                    </div>
                    <div class="col px-0 pt-1">
                        <marquee behavior="scroll" direction="left">
                            {{@$notice->data->title}}
                        </marquee>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.menu-container {
    background-color: #1a1b27;
    border-radius: 10px;
    padding: 15px 10px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 5px;
    width: 100%;
    max-width: 900px;
box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;}

  .menu-item {
    text-align: center;
  }

  .icon {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 10px;
    font-size: 24px;
    color: white;
    box-shadow: 0 0 15px rgba(255,255,255,0.1);
    transition: 0.3s;
  }

  .blue { background: #3d63ff; }
  .purple { background: #9a6cff; }
  .teal { background: #5bd3d1; }
  .lightblue { background: #6ad5ff; }
  .green { background: #58d76f; }
  .lavender { background: #9ca6ff; }

.menu-item p {
    margin: 0;
    font-size: 12px;
    color: #fff;
}

  .menu-item:hover .icon {
    transform: scale(1.1);
    box-shadow: 0 0 15px rgba(255,255,255,0.3);
  }
</style>
<div class="menu-container">
  <div class="menu-item">
    <div class="icon blue"><i class="fa-solid fa-crown"></i></div>
    <p>Official</p>
  </div>

  <div class="menu-item">
    <div class="icon purple"><i class="fa-solid fa-message"></i></div>
    <p>Help Center</p>
  </div>

  <div class="menu-item">
    <div class="icon teal"><i class="fa-solid fa-download"></i></div>
    <p>Download Center</p>
  </div>

  <div class="menu-item">
    <div class="icon lightblue"><i class="fa-solid fa-globe"></i></div>
    <p>Language</p>
  </div>

  <div class="menu-item">
    <div class="icon green"><i class="fa-solid fa-headset"></i></div>
    <p>Customer Service</p>
  </div>

  <div class="menu-item">
    <div class="icon lavender"><i class="fa-solid fa-circle-info"></i></div>
    <p>About Us</p>
  </div>
</div>

    <!-- Icon Card -->
    <!--<div class="row">-->
    <!--    <a href="{{@$yourLinks->data->apps}}" class="col-3 text-center">-->
    <!--        <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">-->
    <!--            <div class="card-body p-0">-->
    <!--                <ion-icon name="cash-outline" style="height: 40px; width: 40px;"></ion-icon>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <span class="small-font">Apps</span>-->
    <!--    </a>-->
    <!--    <a href="{{@$yourLinks->data->telegram}}" class="col-3 text-center">-->
    <!--        <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">-->
    <!--            <div class="card-body p-0">-->
    <!--                <ion-icon name="card-outline" style="height: 40px; width: 40px;"></ion-icon>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <span class="small-font">Telegram</span>-->
    <!--    </a>-->
    <!--    <a href="{{@$yourLinks->data->youtube}}" class="col-3 text-center">-->
    <!--        <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">-->
    <!--            <div class="card-body p-0">-->
    <!--                <ion-icon name="logo-youtube" style="height: 40px; width: 40px;"></ion-icon>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <span class="small-font">Tutorial</span>-->
    <!--    </a>-->
    <!--    <a href="{{route('pages', 'about')}}" class="col-3 text-center">-->
    <!--        <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">-->
    <!--            <div class="card-body p-0">-->
    <!--                <ion-icon name="information-circle-outline" style="height: 40px; width: 40px;"></ion-icon>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <span class="small-font">About Us</span>-->
    <!--    </a>-->
    <!--</div>-->
        <!-- Card 2 -->
    <div class="row mt-2">
        
         <a href="{{route('user.mining')}}" class="col-6">
            <div class="stat-box p-1">
                <div class="row align-items-center">
                    <div class="col pe-0 text-start" style="margin-top:20px; margin-bottom: 20px;">
                        <div class="value">AI Trading</div>
                        <div class="title">Binance, PayPal</div>
                    </div>
                    <div class="col-auto">
                        <img width="40px" height="40px" style="opacity: 90%" src="https://cdn-icons-png.flaticon.com/128/9590/9590116.png" alt="">
                    </div>
                </div>
            </div>
        </a>
        
        <a href="/onepay" class="col-6">
            <div class="stat-box p-1">
                <div class="row align-items-center">
                    <div class="col pe-0 text-start" style="margin-top:20px; margin-bottom: 20px;">
                        <div class="value">Credit/Debit Card</div>
                        <div class="title">Visa, Mastercard</div>
                    </div>
                    <div class="col-auto">
                        <img width="40px" height="40px" style="opacity: 90%" src="https://cdn-icons-png.flaticon.com/128/9590/9590117.png" alt="">
                    </div>
                </div>
            </div>
        </a>
        
    </div>
    <!-- Card 2 -->
    <br/>
    
<style>
.transaction-box {
    background-color: #1a1b27;
    border-radius: 10px;
    width: 100%;
    max-width: 100%;
    padding: 15px 10px;
box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;    overflow: hidden;
}
  .transaction-box h3 {
    font-size: 18px;
    color: #efc000;
    margin-bottom: 15px;
  }

  .transaction-list {
    height: 300px;
    overflow: hidden;
    position: relative;
  }

  .scroll-content {
    display: flex;
    flex-direction: column;
    animation: scrollUp 25s linear infinite;
  }

  @keyframes scrollUp {
    0% { transform: translateY(0); }
    100% { transform: translateY(-50%); }
  }

  .transaction-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #2f313d;
    border-radius: 8px;
    padding: 10px 15px;
    margin-bottom: 10px;
  }

  .user-info {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .user-info img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
  }

  .user-name {
    font-size: 15px;
    color: #fff;
  }

  .profit-info {
    text-align: right;
  }

  .profit-info strong {
    color: #efc000;
    font-weight: 600;
  }

  .profit-info small {
    display: block;
    color: #aaa;
    font-size: 13px;
  }
</style>

<div class="transaction-box">
  <h3>Transaction Data</h3>
  <div class="transaction-list">
    <div class="scroll-content" id="scrollContent"></div>
  </div>
</div>

<script>
  const usernames = [
    "rajesh", "sonu", "dev", "neha", "rohan", "aayush", "priya", "sahil", "amrit", "ravi",
    "mohan", "reena", "anil", "suman", "tanu", "vijay", "amit", "pankaj", "sneha", "nisha",
    "suresh", "karan", "manish", "komal", "rakesh", "rahul", "harsh", "pooja", "deepak", "riya",
    "alok", "meena", "shreya", "ishan", "arjun", "dipti", "vaibhav", "muskan", "ananya", "vimal"
  ];

  function maskUsername(name) {
    if (name.length <= 2) return name;
    return name.slice(0, 2) + "***" + name.slice(-2);
  }

  function generateTransaction() {
    const name = usernames[Math.floor(Math.random() * usernames.length)];
    const masked = maskUsername(name);
    const amount = Math.floor(Math.random() * (5000 - 200 + 1)) + 200;
    const profit = (amount * (Math.random() * (0.05 - 0.005) + 0.005)).toFixed(3);
    return { name: masked, amount, profit };
  }

  function populateTransactions() {
    const container = document.getElementById("scrollContent");
    container.innerHTML = "";

    // Create more transactions for continuous scrolling effect
    for (let i = 0; i < 20; i++) {
      const { name, amount, profit } = generateTransaction();
      const item = document.createElement("div");
      item.className = "transaction-item";
      item.innerHTML = `
        <div class="user-info">
          <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="user">
          <span class="user-name">${name}</span>
        </div>
        <div class="profit-info">
          <strong>Profit: ${profit}</strong>
          <small>Transaction amount: ${amount}</small>
        </div>
      `;
      container.appendChild(item);
    }

    // Duplicate items for smooth infinite scroll illusion
    container.innerHTML += container.innerHTML;
  }

  populateTransactions();
</script>


    
</div>
<style>
    #appCapsule{
        height: 80vh !important;
    }
</style>
<!-- TradingView Widget BEGIN -->
<!--<div class="tradingview-widget-container">-->
<!--    <div class="tradingview-widget-container__widget"></div>-->
<!--    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>-->
<!--        {-->
<!--            "colorTheme": "dark",-->
<!--            "dateRange": "12M",-->
<!--            "showChart": true,-->
<!--            "locale": "en",-->
<!--            "width": "100%",-->
<!--            "height": "100%",-->
<!--            "largeChartUrl": "",-->
<!--            "isTransparent": true,-->
<!--            "showSymbolLogo": true,-->
<!--            "showFloatingTooltip": true,-->
<!--            "tabs": [-->
<!--            {-->
<!--                "title": "Crypto",-->
<!--                "symbols": [-->
<!--                {-->
<!--                    "s": "BINANCE:BTCUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:SOLUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:ETHUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:XRPUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:MATICUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:AVAXUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:FTMUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:DOGEUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:SHIBUSDT"-->
<!--                },-->
<!--                {-->
<!--                    "s": "BINANCE:TRXUSDT"-->
<!--                }-->
<!--                ],-->
<!--                "originalTitle": "Forex"-->
<!--            }-->
<!--            ]-->
<!--        }-->
<!--    </script>-->
<!--</div>-->
<!-- TradingView Widget END -->

{{-- @if ($sections->sections != null)
    @foreach ($sections->sections as $sections)
        @include(template().'sections.' . $sections)
    @endforeach
@endif --}}


<!-- mt-2 gaph -->
{{-- <div class="mt-2"></div>


<div class="modal fade" id="calculationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ __('Profit calculate') }}</h5>
                <button type="button" class="close btn btn-warning" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-light">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="profit">


            </div>
        </div>
    </div>
</div> --}}


