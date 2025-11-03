<?php
use Illuminate\Support\Facades\Session;
?>

<div>
    {{-- <ul>
        <button
            style=" background-color:
#3490dc; color: white;  margin: 20px;padding: 10px; border-radius: 5px;
 background-color:
#3490dc; color: white;  margin: 20px; text-align: center;padding: 10px; border-radius: 5px;
margin: 5px"
            wire:click="get_userid(1)">شمال</button>
        <button style=" background-color:
#3490dc; color: white; padding: 10px; border-radius: 5px;
margin: 5px"
            wire:click="get_userid(2)">جنوب</button>
    </ul> --}}

    <ul>
        @if ($this->user_type == 'South')
            {{-- Content for user with id == 1 --}}
            <label for="mobile"
                style="display: block; text-align: center; background-color:
         #3490dc; color: white; padding: 10px; border-radius: 5px;">نظام
                الشمال</label>
        @else
            <label for="mobile"
                style="display: block; text-align: center; background-color:
         #3490dc; color: white; padding: 10px; border-radius: 5px;">نظام
                الجنوب</label>
        @endif
    </ul>
    <br>
    <br>

    {{-- @if ($this->showForm) --}}
    <div style="display: flex; gap: 20px;">
        <div class="form-group" style="flex: 1;">

            <label for="mobile">أدخل رقم الموبايل</label>
            <input type="number" id="mobile" wire:model="mobile" class="form-control">
        </div>
        {{-- <div class="row"> --}}
        <div class="form-group" style="flex: 1;">
            <label for="account">أختر أسم العميل:</label>
            <select name="id" wire:model="accountId" class="custom-select">
                <option value="">أختر أسم العميل</option>
                @foreach ($accounts as $account)
                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                @endforeach
            </select>
            @error('accountId')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    {{-- <section id="YMobileDiv "> --}}
    {{-- Buttons for different options --}}

    {{-- @if ($this->userid == 1)
        <button style=" background-color:
       #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
            type="button" class="button x-small" wire:click="$set('div', 'why')">واي</button>

        <button style=" background-color:
        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
            type="button" class="button x-small" wire:click="showError">يمن نت</button>

        <button
            style=" background-color:
             #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
            type="button" class="button x-small" wire:click="showError">يمن 4G </button>
    @endif

    @if ($this->userid == 2)
        <button
            style=" background-color:#3490dc; color: white; padding: 10px; border-radius: 5px;
           margin: 20px"
            type="button" class="button x-small" wire:click="$set('div', 'AdenNet')">عدن
            نت</button>
    @endif
    --}}

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
    @endif

    <section id="YMobileDiv" style="display: none; margin-top: 20px;
            border: 2px solid #3490dc;">
        <label for="Ymobile">يمن موبايل</label>
        <div style="margin-top: 30px" class="col-md-6">

            <button
                style=" background-color:
             #3490dc; color: white; padding: 10px; border-radius: 5px;
               margin: 20px"
                {{-- wire:click="Yemengetoffer">أستعلام</button> --}} wire:click="query_balance">أستعلام</button>


            {{-- query_balance2 --}}
            <button
                style=" background-color:
           #3490dc; color: white; padding: 10px; border-radius: 5px;
            margin: 20px"
                wire:click="query_solfa">فحص السلفه</button>

            {{-- Buttons for different options --}}
            <button
                style=" background-color:
                 #3490dc; color: white; padding: 10px; border-radius: 5px;
                    margin: 20px"
                type="button" class="btn btn-success x-small"
                onclick="document.getElementById('YMbalance').style.display = 'block'
                        document.getElementById('YMcategory').style.display = 'none'
                        document.getElementById('YMoffer').style.display = 'none' ">
                رصيد
            </button>

            <button
                style=" background-color:
                   #3490dc; color: white; padding: 10px; border-radius: 5px;
                    margin: 20px"
                type="button" class="button x-small"
                onclick="document.getElementById('YMbalance').style.display = 'none'
                    document.getElementById('YMcategory').style.display = 'block'
                    document.getElementById('YMoffer').style.display = 'none'">
                شحن
                فوري</button>

            <button
                style=" background-color:
                    #3490dc; color: white; padding: 10px; border-radius: 5px;
                     margin: 20px"
                type="button" class="button x-small"
                onclick="document.getElementById('YMbalance').style.display = 'none'
                    document.getElementById('YMcategory').style.display = 'none'
                    document.getElementById('YMoffer').style.display = 'block'">
                باقات</button>

        </div>
        {{-- Balance Section --}}
        {{-- @if ($view === 'balance') --}}
        <div id="YMbalance" class="col-md-6" style="display: none; margin-top: 20px;">
            <h3>تسديد رصيد</h3>
            <form wire:submit.prevent="bill_balance">
                <div class="form-group">
                    <label for="amount">ادخل المبلغ</label>
                    <input type="number" wire:model="amount" class="form-control">
                </div>

                {{-- <div class="form-group">
                    <label for="account">أختر أسم العميل:</label>
                    <select name="id" wire:model="accountId" class="custom-select">
                        <option value="">أختر أسم العميل</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                        @endforeach
                    </select>
                    @error('accountId')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div> --}}

                <button
                    style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                    type="submit" class="btn btn-primary">تسديد</button>
            </form>
        </div>
        {{-- @endif --}}

        {{-- Category Charge Section --}}
        {{-- @if ($view === 'category') --}}
        <div id="YMcategory" class="col-md-6" style=" display: none;margin-top: 20px;">
            <h3>الفئات</h3>
            <form wire:submit.prevent="chargeWithCategory">

                <div id="packageSelect">
                    @foreach ($categories as $catogray)
                        <div style="margin-bottom: 5px;">
                            <input type="radio" wire:model="amount" value="{{ $catogray->Cat_price }}">
                            <label>فئة {{ $catogray->Cat_num }} - السعر
                                {{ number_format($catogray->Cat_price) }}
                                ريال - {{ $catogray->Cat_Validity_period }}</label>
                        </div>
                    @endforeach
                </div>
                {{-- <div class="form-group">
                    <label for="account">أختر أسم العميل:</label>
                    <select name="id" wire:model="accountId" class="custom-select">
                        <option value="">أختر أسم العميل</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                        @endforeach
                    </select>
                    @error('accountId')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div> --}}
                <button
                    style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                    type="submit" class="btn btn-primary">تسديد</button>
            </form>
        </div>
        {{-- @endif --}}

        {{-- Offers Section --}}

        <div id="YMoffer" class="col-md-6" style=" display: none;margin-top: 20px;">
            <h3>الباقات</h3>
            <form wire:submit.prevent="renewOffer">
                <div id="packageSelect">
                    @foreach ($offers as $offer)
                        <div style="margin-bottom: 5px;">
                            <input type="radio" wire:model="offerId" value="{{ $offer->offerId }}">
                            <label>باقه {{ $offer->offer_nameAr }} - السعر
                                {{ number_format($offer->offer_price) }}
                                ريال - </label>
                        </div>
                    @endforeach
                </div>
                {{--
                        <select wire:model="offerId" class="custom-select">
                            @foreach ($offers as $offer)
                                <option value="{{ $offer->offerId }}">{{ $offer->offer_nameAr }} - السعر
                                    {{ $offer->offer_price }}</option>
                            @endforeach
                        </select> --}}

                <button
                    style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                    type="submit" class="btn btn-primary">تسديد</button>

                {{-- <button type="submit" class="btn btn-primary">تجديد</button> --}}
            </form>
        </div>
    </section>


    {{-- YOU Section --}}

    <section id="YouSectionDiv" style="display: none; margin-top: 20px;
         border: 2px solid #3490dc;">
        يو
        <div class="col-md-6">

            {{-- Buttons for different options --}}
            <button
                style=" background-color:
              #3490dc; color: white; padding: 10px; border-radius: 5px;
                 margin: 20px"
                type="button" class="btn btn-success x-small"
                onclick="document.getElementById('Youbalance').style.display = 'block'
                     document.getElementById('Youcategory').style.display = 'none'
                     document.getElementById('Youoffer').style.display = 'none' ">
                رصيد
            </button>

            <button
                style=" background-color:
                #3490dc; color: white; padding: 10px; border-radius: 5px;
                 margin: 20px"
                type="button" class="button x-small"
                onclick="document.getElementById('Youbalance').style.display = 'none'
                 document.getElementById('Youcategory').style.display = 'block'
                 document.getElementById('Youoffer').style.display = 'none'">

                شحن
                فوري</button>

            <button
                style=" background-color:
                 #3490dc; color: white; padding: 10px; border-radius: 5px;
                  margin: 20px"
                type="button" class="button x-small"
                onclick="document.getElementById('Youbalance').style.display = 'none'
                 document.getElementById('Youcategory').style.display = 'none'
                 document.getElementById('Youoffer').style.display = 'block'">
                باقات</button>

            {{-- Balance Section --}}

            <div id="Youbalance" class="col-md-6" style="display: none; margin-top: 20px;">
                <h3>تسديد رصيد</h3>
                <form wire:submit.prevent="you_balance">

                    <div class="form-group">
                        <label for="amount">ادخل المبلغ</label>
                        <input type="number" wire:model="num" class="form-control">
                    </div>
                    <div>
                        <label>نوع الشريحة:</label>
                        <div>
                            <input type="radio" id="prepaid" wire:model="type" value="prepaid" required>
                            <label for="prepaid">دفع مسبق </label>
                        </div>
                        <div>
                            <input type="radio" id="postpaid" wire:model="type" value="postpaid" required>
                            <label for="postpaid"> فوترة</label>
                        </div>
                    </div>

                    <button
                        style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                        type="submit" class="btn btn-primary">تسديد</button>


                </form>
            </div>
            {{-- @endif --}}

            {{-- Category Charge Section --}}

            <div id="Youcategory" class="col-md-6" style="display: none; margin-top: 20px;">
                {{-- <h3>الفئات</h3> --}}
                <form wire:submit.prevent="chargeYouCategory">
                    <div style="margin-bottom: 15px;">
                        <label for="category">أختر الفئة:</label>
                        <div
                            style="margin-top: 10px; padding: 10px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num1" wire:model="num" value="4" required>
                                <label for="num1">فئة 410-496YER</label>
                            </div>
                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num2" wire:model="num" value="6" required>
                                <label for="num2">فئة 830-1004YER</label>
                            </div>
                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num3" wire:model="num" value="7" required>
                                <label for="num3">فئة 1250-1513YER</label>
                            </div>
                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num4" wire:model="num" value="8" required>
                                <label for="num4">فئة 2500-3025YER</label> 
                            </div>
                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num5" wire:model="num" value="9" required>
                                <label for="num5">فئة 5000-6050YER</label>
                            </div>
                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num6" wire:model="num" value="10" required>
                                <label for="num6">فئة 7500-9075YER</label>
                            </div>
                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num7" wire:model="num" value="11" required>
                                <label for="num7">فئة 10000-12100YER</label>
                            </div>
                        </div>
                        <span style="color: #555; font-size: 12px; margin-top: 10px; display: block;">يرجى
                            اختيار الفئة المناسبة من الخيارات أعلاه.</span>
                    </div>

                    <button
                        style=" background-color:
                            #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                        type="submit" class="btn btn-primary">تسديد</button>

                    {{-- <button type="submit" class="btn btn-primary">شحن</button> --}}
                </form>
            </div>


            {{-- Offers Section --}}
            {{-- @if ($view === 'youoffer') --}}
            <div id="Youoffer" class="col-md-6" style="display: none; margin-top: 20px;">
                <div class="col-md-6" style="margin-top: 20px;">
                    {{-- <h3>الباقات</h3> --}}
                    <form wire:submit.prevent="YouBillOffer">
                        <div style="margin-bottom: 15px;">
                            <label for="packageSelect">أختر الباقة:</label>
                            <div id="packageSelect"
                                style="margin-top: 10px; padding: 10px; border:
                                1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
                                @foreach ($you_offers as $you_offer)
                                    <div>
                                        <input type="radio" id="package_{{ $you_offer['id'] }}" wire:model="num"
                                            value="{{ $you_offer['unified_code'] }}">
                                        <label for="package_{{ $you_offer['id'] }}">
                                            {{ $you_offer['name'] }} - {{ $you_offer['fueture'] }} -
                                            {{ number_format($you_offer['price']) }} ريال
                                        </label>
                                    </div>
                                @endforeach
                                <!-- Add more radio buttons as needed -->
                            </div>
                        </div>

                        <button
                            style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                            type="submit" class="btn btn-primary">تسديد</button>

                    </form>
                </div>

            </div>
    </section>
    {{-- @endif --}}


    {{-- @if ($div === 'Sabaphone') --}}
    <section id="Sabphon_SectionDiv" style="display: none; margin-top: 20px;
         border: 2px solid #3490dc; ">
        سبأفون
        <div class="col-md-6">

            {{-- Buttons for different options --}}
            <button
                style=" background-color:
                     #3490dc; color: white; padding: 10px; border-radius: 5px;
                        margin: 20px"
                type="button" class="btn btn-success x-small"
                onclick="document.getElementById('SAbbalance').style.display = 'block'
                            document.getElementById('Sabcategory').style.display = 'none'
                            document.getElementById('Saboffer').style.display = 'none' ">
                رصيد
            </button>

            <button
                style=" background-color:
                       #3490dc; color: white; padding: 10px; border-radius: 5px;
                        margin: 20px"
                type="button" class="button x-small"
                onclick="document.getElementById('Sabbalance').style.display = 'none'
                        document.getElementById('Sabcategorys').style.display = 'block'
                        document.getElementById('Saboffer').style.display = 'none'">
                شحن
                فوري</button>

            <button
                style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;
                         margin: 20px"
                type="button" class="button x-small"
                onclick="document.getElementById('SAbbalance').style.display = 'none'
                        document.getElementById('Sabcategory').style.display = 'none'
                        document.getElementById('Saboffer').style.display = 'block'">
                باقات</button>
            {{-- Balance Section --}}

            <div id="SAbbalance" class="col-md-6" style="display: none; margin-top: 20px;">
                <h3> شحن وحدات سبأفون حسب الطلب</h3>
                <form wire:submit.prevent="Sabphone_Units">

                    <div class="form-group">
                        <label for="amount">ادخل كميه الوحدات سعر الوحدة 120 ريال</label>
                        <input type="number" wire:model="amount" class="form-control">
                    </div>

                    <button
                        style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                        type="submit" class="btn btn-primary">تسديد</button>

                    {{-- <button type="submit" class="btn btn-primary">تسديد</button> --}}
                </form>
            </div>

            {{-- Category Charge Section --}}

            <div id="Sabcategorys" class="col-md-6" style="display: none; margin-top: 20px;">

                <h3>الفئات</h3>
                <form wire:submit.prevent="SabphoneCategory">
                    @if ($this->userid == 1)
                        <div style="margin-bottom: 15px;">
                            <label for="category">أختر الفئة:</label>
                            <div
                                style="margin-top: 10px; padding: 10px; border: 1px solid #ccc;
                                    border-radius: 5px; background-color: #f9f9f9;">
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num1" wire:model="num" value="150" required>
                                    <label for="num1">فئة 150 السعر 1815 ريال</label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num2" wire:model="num" value="22.5" required>
                                    <label for="num2"> فئة 22.5 السعر 272 ريال</label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num3" wire:model="num" value="85" required>
                                    <label for="num3">فئة 85 السعر 1029 ريال </label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num4" wire:model="num" value="60" required>
                                    <label for="num4">فئة 60 السعر 726 ريال YER</label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="45" required>
                                    <label for="num5">فئة -45 السعر 545 ريال YER</label>
                                </div>

                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="1270" required>
                                    <label for="num5">فئة -1270 السعر 15367 ريال YER</label>
                                </div>

                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="45" required>
                                    <label for="num5">فئة -40 السعر 484 ريال YER</label>
                                </div>

                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="45" required>
                                    <label for="num5">فئة -100 السعر 1210 ريال YER</label>
                                </div>

                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="45" required>
                                    <label for="num5">فئة -505 السعر 6111 ريال YER</label>
                                </div>

                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="45" required>
                                    <label for="num5">فئة -300 السعر 3630 ريال YER</label>
                                </div>

                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="45" required>
                                    <label for="num5">فئة -209 السعر 2529 ريال YER</label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="45" required>
                                    <label for="num5">فئة -125 السعر 1513 ريال YER</label>
                                </div>
                            </div>
                            <span style="color: #555; font-size: 12px; margin-top: 10px; display: block;">يرجى
                                اختيار الفئة المناسبة من الخيارات أعلاه.</span>
                        </div>
                    @else
                        <div style="margin-bottom: 15px;">
                            <label for="category">أختر الفئة:</label>
                            <div
                                style="margin-top: 10px; padding: 10px; border: 1px solid #ccc;
                                   border-radius: 5px; background-color: #f9f9f9;">
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num1" wire:model="num" value="600" required>
                                    <label for="num1">فئة 600 السعر 960 ريال 7 يوم</label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num2" wire:model="num" value="1000" required>
                                    <label for="num2"> فئة 1000 السعر 1600 ريال15 يوم</label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num3" wire:model="num" value="1650" required>
                                    <label for="num3">فئة 1650 السعر 2640 ريال 30 يوم</label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num4" wire:model="num" value="2500" required>
                                    <label for="num4">فئة 2500 السعر 4000 ريال YER 45 يوم</label>
                                </div>
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="5000" required>
                                    <label for="num5">فئة -5000 السعر 8000 ريال YER 100 يوم</label>
                                </div>

                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="num5" wire:model="num" value="10000" required>
                                    <label for="num5">فئة -10000 السعر 16000 ريال YER 220 يوم</label>
                                </div>
                            </div>
                            <span style="color: #555; font-size: 12px; margin-top: 10px; display: block;">يرجى
                                اختيار الفئة المناسبة من الخيارات أعلاه.</span>
                        </div>
                    @endif


                    <button
                        style=" background-color:
                            #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                        type="submit" class="btn btn-primary">تسديد</button>

                    {{-- <button type="submit" class="btn btn-primary">شحن</button> --}}
                </form>
            </div>

            {{-- باقات سبأفون جنوب --}}
            <div id="Saboffer" class="col-md-6" style="display: none; margin-top: 20px;">
                <h3>الباقات</h3>
                <form wire:submit.prevent="SabphoneBillOffer">
                    <div style="margin-bottom: 15px;">
                        <label for="packageSelect">أختر الباقة:</label>
                        <div id="packageSelect"
                            style="margin-top: 10px; padding: 10px; border:
                               1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
                            @php
                                if ($this->userid == 1) {
                                    # code...
                                    $Sab_offers = App\Models\recharge\SabaphoneModel::where('area', 'South')->get();
                                } else {
                                    $Sab_offers = App\Models\recharge\SabaphoneModel::where('area', 'North')->get();
                                }
                            @endphp

                            @foreach ($Sab_offers as $Sab_offer)
                                <div style="margin-bottom: 5px;">
                                    <input type="radio" id="package_{{ $Sab_offer['id'] }}" wire:model="num"
                                        value="{{ $Sab_offer['unified_code'] }}">
                                    <label for="package_{{ $Sab_offer['id'] }}">
                                        {{ $Sab_offer['name'] }} -

                                        {{ number_format($Sab_offer['price']) }} ريال
                                    </label>
                                </div>
                            @endforeach
                            <!-- Add more radio buttons as needed -->
                        </div>
                    </div>

                    <button
                        style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                        type="submit" class="btn btn-primary">تسديد</button>

                    {{-- <button type="submit" class="btn btn-primary">تجديد</button> --}}
                </form>
            </div>

        </div>
    </section>
    {{-- @endif --}}

    {{-- @if ($div === 'why') --}}
    <section id="WhySectionDiv" style="display: none;margin-top: 20px; border: 2px solid #3490dc; ">
        واي
        <div class="col-md-6">
            <button
                style=" background-color:
          #3490dc; color: white; padding: 10px; border-radius: 5px;
             margin: 20px"
                type="button" class="btn btn-success x-small"
                onclick="document.getElementById('whybalance').style.display = 'block'
                 document.getElementById('whycategory').style.display = 'none'
                 document.getElementById('whyoffer').style.display = 'none' ">
                رصيد
            </button>

            <button
                style=" background-color:
            #3490dc; color: white; padding: 10px; border-radius: 5px;
             margin: 20px"
                type="button" class="button x-small"
                onclick="document.getElementById('whybalance').style.display = 'none'
             document.getElementById('whycategory').style.display = 'block'
             document.getElementById('whyoffer').style.display = 'none'">

                شحن
                فوري</button>

            <button
                style=" background-color:
             #3490dc; color: white; padding: 10px; border-radius: 5px;
              margin: 20px"
                type="button" class="button x-small"
                onclick="document.getElementById('whybalance').style.display = 'none'
             document.getElementById('whycategory').style.display = 'none'
             document.getElementById('whyoffer').style.display = 'block'">
                باقات</button>

            <div id="whybalance" class="col-md-6" style="display: none;margin-top: 20px;">
                <h3>تسديد رصيد واي</h3>
                <form wire:submit.prevent="why_Bill_balance">

                    <div class="form-group">
                        <label for="amount">ادخل المبلغ</label>
                        <input type="number" wire:model="num" class="form-control" required>
                    </div>

                    <button
                        style=" background-color:
                                #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                        type="submit" class="btn btn-primary">تسديد</button>
                    {{-- <button type="submit" class="btn btn-primary">تسديد</button> --}}
                </form>
            </div>


            {{-- Category Charge Section --}}

            <div id="whycategory" class="col-md-6" style="display: none;margin-top: 20px;">
                <h3>الفئات</h3>
                <form wire:submit.prevent="why_Charge">

                    <div style="margin-bottom: 15px;">
                        <label for="category">أختر الفئة:</label>
                        <div
                            style="margin-top: 10px; padding: 10px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">

                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num1" wire:model="num" value="0" required>
                                <label for="num1">فئة 0 السعر 7260 ريال</label>
                            </div>

                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num2" wire:model="num" value="2000" required>
                                <label for="num2">فئة -2000 السعر 2420 ريال</label>
                            </div>

                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num4" wire:model="num" value="900" required>
                                <label for="num4">فئة 900 السعر 1089 ريال YER</label>
                            </div>

                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num5" wire:model="num" value="500" required>
                                <label for="num5">فئة -500 السعر 605 ريال YER</label>
                            </div>

                            <div style="margin-bottom: 5px;">
                                <input type="radio" id="num6" wire:model="num" value="180" required>
                                <label for="num6">فئة -180 السعر 217 ريال YER</label>
                            </div>
                        </div>

                        <span style="color: #555; font-size: 12px; margin-top: 10px; display: block;">
                            يرجى اختيار الفئة المناسبة من الخيارات أعلاه.
                        </span>

                        <!-- Display the selected value (optional) -->
                        <div style="margin-top: 10px;">
                            <p>الفئة المختارة: {{ $this->num }}</p>
                        </div>
                    </div>


                    <button
                        style=" background-color:
                            #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                        type="submit" class="btn btn-primary">تسديد</button>

                    {{-- <button type="submit" class="btn btn-primary">شحن</button> --}}
                </form>
            </div>


            {{-- Offers Section --}}
            <div id="whyoffer" class="col-md-6" style="display: none;margin-top: 20px;">
                <h3>الباقات</h3>
                <form wire:submit.prevent="why_offers_bill">

                    <div style="margin-bottom: 15px;">
                        <label for="packageSelect">أختر الباقة:</label>
                        <div id="packageSelect"
                            style="margin-top: 10px; padding: 10px; border:
                                1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
                            @php
                                $why_offers = App\Models\recharge\WhyOffers::get();
                            @endphp
                            <br>
                            @foreach ($why_offers as $why_offer)
                                <div style="margin-bottom: 5px;">

                                    <input type="radio" id="package_{{ $why_offer['id'] }}"
                                        wire:model="selectedPackage"
                                        value="{{ json_encode(['quantity' => $why_offer['quantity'], 'unified_code' => $why_offer['unified_code']]) }}">

                                    <label for="package_{{ $why_offer['id'] }}">
                                        {{ $why_offer['name'] }} -
                                        {{ $why_offer['internet'] }}نت
                                        {{ $why_offer['messages'] }} -رسائل
                                        {{ $why_offer['calls'] }} اتصال-
                                        {{ number_format($why_offer['price']) }} ريال
                                    </label>
                                </div>
                            @endforeach
                            <!-- Add more radio buttons as needed -->
                        </div>
                    </div>


                    <button
                        style=" background-color:
                        #3490dc; color: white; padding: 10px; border-radius: 5px;margin: 20px"
                        type="submit" class="btn btn-primary">تسديد</button>

                    {{-- <button type="submit" class="btn btn-primary">تجديد</button> --}}
                </form>
            </div>

    </section>
    {{-- @endif --}}


    {{-- @if ($div === 'AdenNet') --}}
    <section id="AdenNet" class="col-md-6" style="display: none; margin-top: 20px;">
        <h3>تسديد باقات عدن نت</h3>
        <form wire:submit.prevent="Aden_net_Offer">

            <div style="margin-bottom: 15px;">
                <label for="category">أختر الفئة:</label>
                <div
                    style="margin-top: 10px; padding: 10px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
                    <div style="margin-bottom: 5px;">
                        <input type="radio" id="num1" wire:model="num" value="3000" required>
                        <label for="num1">فئة -3000 الف 20 قيقا</label>
                    </div>
                    <div style="margin-bottom: 5px;">
                        <input type="radio" id="num2" wire:model="num" value="6000" required>
                        <label for="num2">فئة 6000 40 قيقا</label>
                    </div>
                    <div style="margin-bottom: 5px;">
                        <input type="radio" id="num3" wire:model="num" value="9000" required>
                        <label for="num3">فئة -9000 60 قيقا</label>
                    </div>
                    <div style="margin-bottom: 5px;">
                        <input type="radio" id="num4" wire:model="num" value="12000" required>
                        <label for="num4">فئة -12000 80 قيقا</label>
                    </div>
                    <div style="margin-bottom: 5px;">
                        <input type="radio" id="num5" wire:model="num" value="30000" required>
                        <label for="num5">فئة -30000 بسعر تجاري</label>
                    </div>
                </div>
                <span style="color: #555; font-size: 12px; margin-top: 10px; display: block;">يرجى
                    اختيار الفئة المناسبة من الخيارات أعلاه.</span>
            </div>


            <button type="submit" class="btn btn-primary">شحن</button>
        </form>
    </section>

    {{--

     <script>
        document.addEventListener('livewire:initialized', () => {
            const mobileInput = document.getElementById('mobile');
            const YMobileDiv = document.getElementById('YMobileDiv');

            // Function to check if input value starts with '77' or '78'
            function checkMobileInput() {
                const inputVal = mobileInput.value;
                if (inputVal.startsWith('77') || inputVal.startsWith('78')) {
                    YMobileDiv.style.display = 'block';
                } else {
                    YMobileDiv.style.display = 'none';
                }
            }

            // Run the check once when the page loads
            checkMobileInput();

            // Add an event listener to update display on input change
            mobileInput.addEventListener('input', checkMobileInput);
        });
    </script>  --}}

    <script>
        document.addEventListener('livewire:initialized', () => {
            // const userId = {{ Session::get('userId') }};
           const userType = '{{ Session::get('user_type') }}';
           console.log('User Type:', userType);

            function checkInput() {
                const inputVal = document.getElementById('mobile').value;
                if (inputVal.startsWith('77') || inputVal.startsWith('78')) {

                    document.getElementById('YMobileDiv').style.display = 'block';
                    // document.getElementById('newsec2').style.display = 'none';
                    document.getElementById('YouSectionDiv').style.display = 'none';
                    document.getElementById('Sabphon_SectionDiv').style.display = 'none';
                    document.getElementById('WhySectionDiv').style.display = 'none';
                    document.getElementById('AdenNet').style.display = 'none';
                    document.getElementById('yementnetDiv').style.display = 'none';
                    document.getElementById('yement4GDiv').style.display = 'none';
                    document.getElementById('mobile').addEventListener('input', function() {
                        document.getElementById('mobile1').value = this.value;
                        // document.getElementById('YMobileDiv').style.display = 'block';
                    });
                } else if (inputVal.startsWith('71')) {

                    document.getElementById('Sabphon_SectionDiv').style.display = 'block';
                    document.getElementById('YouSectionDiv').style.display = 'none';
                    document.getElementById('YMobileDiv').style.display = 'none';
                    document.getElementById('WhySectionDiv').style.display = 'none';
                    document.getElementById('yement4GDiv').style.display = 'none';
                    document.getElementById('AdenNet').style.display = 'none';
                    document.getElementById('mobile').addEventListener('input', function() {
                        document.getElementById('Asdl_num').value = this.value;
                    });
                } else if (inputVal.startsWith('73')) {
                    // document.getElementById('newsec2').style.display = 'block';
                    // document.getElementById('newsec').style.display = 'none';
                    document.getElementById('YouSectionDiv').style.display = 'block';
                    document.getElementById('YMobileDiv').style.display = 'none';
                    document.getElementById('Sabphon_SectionDiv').style.display = 'none';
                    document.getElementById('WhySectionDiv').style.display = 'none';
                    document.getElementById('AdenNet').style.display = 'none';
                    document.getElementById('yementnetDiv').style.display = 'none';
                    document.getElementById('yement4GDiv').style.display = 'none';

                    document.getElementById('mobile').addEventListener('input', function() {
                        document.getElementById('You_num').value = this.value;
                    });
                } else if (inputVal.startsWith('70') && userId == 'South') {
                    document.getElementById('WhySectionDiv').style.display = 'block';
                    document.getElementById('Sabphon_SectionDiv').style.display = 'none';
                    // document.getElementById('yementnetDiv').style.display = 'block';
                    document.getElementById('YouSectionDiv').style.display = 'none';
                    document.getElementById('YMobileDiv').style.display = 'none';
                    document.getElementById('yement4GDiv').style.display = 'none';
                    document.getElementById('AdenNet').style.display = 'none';

                    document.getElementById('mobile').addEventListener('input', function() {
                        document.getElementById('Asdl_num').value = this.value;
                    });
                } else if (inputVal.startsWith('79') && userId == 'North') {
                    document.getElementById('AdenNet').style.display = 'block';
                    // document.getElementById('newsec2').style.display = 'block';
                    // document.getElementById('newsec').style.display = 'none';
                    // document.getElementById('yementnetDiv').style.display = 'block';
                    document.getElementById('Sabphon_SectionDiv').style.display = 'none'
                    document.getElementById('YouSectionDiv').style.display = 'none';
                    document.getElementById('YMobileDiv').style.display = 'none';
                    document.getElementById('yement4GDiv').style.display = 'none';
                    document.getElementById('WhySectionDiv').style.display = 'none';

                    document.getElementById('mobile').addEventListener('input', function() {
                        document.getElementById('Asdl_num').value = this.value;
                    });
                }
            }

            // Run checkInput when the page loads and when the input changes.
            document.getElementById('mobile').addEventListener('input', checkInput);
            checkInput(); // Initial check when the page is loaded.

        });
    </script>

    {{-- @endsection --}}
</div>
