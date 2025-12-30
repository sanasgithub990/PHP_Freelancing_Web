<?php include("header.php"); ?>

<div class="all">
    <div class="body">
        <div class="container" id="containerr">
            <div class="left">
                <p>Payment methods</p>
                <hr style="border: 1px solid #ccc; margin: 0 15px;">
                <div class="methods">
                    <div class="payment-method" onclick="doFun()" id="tColorA" style="color: greenyellow;">
                        <i class="fa-solid fa-credit-card"></i> Credit Cards
                    </div>

                    <div class="payment-method" onclick="doFunA()" id="tColorB">
                        <i class="fa-solid fa-building-columns"></i> Internet Banks
                    </div>
                    <div class="payment-method" onclick="doFunB()" id="tColorC">
                        <i class="fa-solid fa-wallet"></i> Apple/Google Pay
                    </div>
                </div>
                <hr style="border: 1px solid #ccc; margin: 0 15px;">
            </div>
            <div class="center">
                <a href="#">
                    <img alt="Credit Card Logos" title="Credit Card Logos" src="https://www.shift4shop.com/images/credit-card-logos/cc-lg-4.png" width="250" height="auto" />
                </a>
                <hr style="border: 1px solid #ccc; margin: 0 px;">

                <div class="card-details">
                    <form>
                        <p>Card number</p>
                        <div class="c-number" id="c-number">
                            <input id="number" class="cc-number" placeholder="Card number" maxlength="19" required>
                            <i class="fa-solid fa-credit-card" style="margin: 0; font-size: 24px; color: #aaa;"></i>
                        </div>
                        <div class="c-details">
                            <div>
                                <p class="label">Expiry Date</p>
                                <input id="e-date" class="cc-exp" placeholder="MM/YY" maxlength="5" required>
                            </div>
                            <div>
                                <p>CVV</p>
                                <div class="cvv-box" id="cvv-box">
                                    <input id="cvv" class="cc-cvv" placeholder="CVV" maxlength="3" required>
                                    <i class="fa-solid fa-circle-question" title="3 digits on the back of the card" style="font-size: 24px; color: #aaa;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="email">
                            <p>Email</p>
                            <input type="email" placeholder="example@gmail.com" required maxlength="30">
                        </div>
                        <button class="buton">PAY NOW</button>
                    </form>
                </div>
                <div class="internet-banks">
                    <div class="select-bank">
                        <p>Select Bank</p>
                        <select>
                            <option>Select Bank</option>
                            <option>Muslim commercial bank</option>
                            <option>Meezan Bank</option>
                            <option>National Bank of Pakistan</option>
                        </select>
                    </div>
                    <div class="account-num" id="account-num">
                        <p>Account Number</p>
                        <input id="acc-number" class="acc-number" placeholder="Account number" maxlength="24" required>
                        <span id="validation-message"></span>
                    </div>
                    <div class="amount" id="amount">
                        <p>Amount</p>
                        <input id="amount" class="amount" placeholder="Amount" required>
                    </div>

                    <button class="buton">Transfer</button>
                </div>
                <div class="others">
                    <div class="select">
                        <p>Select Apple/Google</p>
                        <select>
                            <option>Select</option>
                            <option>Apple</option>
                            <option>Google</option>
                        </select>
                    </div>
                    <div class="username" id="username">
                        <p>Email</p>
                        <input id="user-name" class="user-name" placeholder="email@gmail.com" maxlength="24" required>
                    </div>
                    <div class="password" id="password">
                        <p>Password</p>
                        <input id="pass" class="pass" placeholder="Password" required>
                    </div>
                    <button class="buton">Submit</button>
                </div>
            </div>
            <div class="right">
                <p>Order information</p>
                <hr style="border: 1px solid #ccc; margin: 0 15px;">
                <div class="details">
                    <div style="font-weight: bold; padding: 4px 0;">
                        Order description
                    </div>
                    <div>Test Payment</div>
                    <hr style="border: 1px solid #ccc;">
                    <a href="#">
                        <img alt="Credit Card Logos" title="Credit Card Logos" src="https://www.shift4shop.com/images/credit-card-logos/cc-lg-4.png" style="max-width: 100%; height: auto;" />
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>