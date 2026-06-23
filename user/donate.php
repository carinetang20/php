<style>
.donate-page{
    max-width:1200px;
    margin:0 auto;
    padding:40px 20px 80px;
}

.donation-header{
    text-align:center;
    margin-bottom:40px;
}

.donation-tag{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:8px 16px;
    border-radius:999px;
    background:rgba(34,197,94,.12);
    color:#22c55e;
    font-weight:600;
}

.donation-title{
    margin-top:18px;
    font-size:2.6rem;
    font-weight:800;
}

.donation-subtitle{
    max-width:650px;
    margin:12px auto 0;
    line-height:1.8;
}

.donation-layout{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:24px;
}

.donation-form-card,
.impact-card{
    border-radius:24px;
    padding:30px;
}

.amount-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;
    margin-top:20px;
}

.amount-btn{
    border:none;
    padding:16px;
    border-radius:14px;
    font-weight:700;
    cursor:pointer;
}

.amount-btn.active{
    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );
    color:white;
}

.custom-amount{
    margin-top:20px;
}

.custom-amount input,
.form-group input,
.form-group select{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:1px solid rgba(148,163,184,.25);
}

.donation-fields{
    margin-top:24px;
}

.form-group{
    margin-bottom:18px;
}

.payment-options{
    display:grid;
    gap:12px;
}

.payment-card{
    display:flex;
    align-items:center;
    gap:12px;
    padding:16px;
    border-radius:14px;
    cursor:pointer;
}

.donate-btn{
    width:100%;
    margin-top:24px;
    border:none;
    padding:16px;
    border-radius:14px;
    color:white;
    font-weight:700;
    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );
}

.impact-item{
    display:flex;
    gap:14px;
    margin-top:18px;
}

.impact-item i{
    color:#22c55e;
    font-size:1.4rem;
}
</style>
</head>
<div class="donate-page">

    <div class="donation-header">

        <span class="donation-tag">
            <i class="bi bi-heart-fill"></i>
            Community Fundraising
        </span>

        <h1 class="donation-title">
            Make a Difference Today
        </h1>

        <p class="donation-subtitle">
            Every contribution helps us support families, education,
            environmental programmes and community development projects.
        </p>

    </div>


    <div class="donation-layout">

        <!-- LEFT -->
        <div class="donation-form-card">

            <h3>
                <i class="bi bi-cash-stack"></i>
                Choose Donation Amount
            </h3>

            <div class="amount-grid">

                <button class="amount-btn">RM10</button>
                <button class="amount-btn">RM25</button>
                <button class="amount-btn active">RM50</button>
                <button class="amount-btn">RM100</button>
                <button class="amount-btn">RM250</button>
                <button class="amount-btn">RM500</button>

            </div>

            <div class="custom-amount">

                <label>
                    Custom Amount
                </label>

                <input
                    type="number"
                    placeholder="Enter amount">

            </div>


            <div class="donation-fields">

                <div class="form-group">

                    <label>
                        Full Name
                    </label>

                    <input
                        type="text"
                        placeholder="Your name">

                </div>

                <div class="form-group">

                    <label>
                        Email Address
                    </label>

                    <input
                        type="email"
                        placeholder="example@email.com">

                </div>

                <div class="form-group">

                    <label>
                        Donation Purpose
                    </label>

                    <select>

                        <option>
                            General Community Fund
                        </option>

                        <option>
                            Education Programmes
                        </option>

                        <option>
                            Family Assistance
                        </option>

                        <option>
                            Environmental Projects
                        </option>

                    </select>

                </div>

            </div>


            <h4 class="payment-title">
                Payment Method
            </h4>

            <div class="payment-options">

                <label class="payment-card">

                    <input type="radio" name="payment">

                    <i class="bi bi-credit-card"></i>

                    Credit / Debit Card

                </label>

                <label class="payment-card">

                    <input type="radio" name="payment">

                    <i class="bi bi-bank"></i>

                    Online Banking

                </label>

                <label class="payment-card">

                    <input type="radio" name="payment">

                    <i class="bi bi-wallet2"></i>

                    E-Wallet

                </label>

            </div>


            <button class="donate-btn">

                <i class="bi bi-heart-fill"></i>

                Donate Now

            </button>

        </div>


        <!-- RIGHT -->
        <div class="impact-card">

            <h3>
                Your Impact
            </h3>

            <div class="impact-item">

                <i class="bi bi-book"></i>

                <div>

                    <strong>
                        RM25
                    </strong>

                    <span>
                        Supports educational materials
                    </span>

                </div>

            </div>

            <div class="impact-item">

                <i class="bi bi-basket"></i>

                <div>

                    <strong>
                        RM50
                    </strong>

                    <span>
                        Provides food assistance
                    </span>

                </div>

            </div>

            <div class="impact-item">

                <i class="bi bi-tree"></i>

                <div>

                    <strong>
                        RM100
                    </strong>

                    <span>
                        Funds environmental activities
                    </span>

                </div>

            </div>

            <div class="impact-item">

                <i class="bi bi-people-fill"></i>

                <div>

                    <strong>
                        RM250+
                    </strong>

                    <span>
                        Supports major community projects
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>
