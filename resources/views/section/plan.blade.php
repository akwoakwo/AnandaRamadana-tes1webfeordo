<section class="plan">
    <div class="container plan__wrapper">

        <div class="plan__header">
            <h2 class="plan__title">Choose Plan <br> That’s Right For You</h2>
            <p class="plan__desc">
                Choose plan that works best for you, feel free to contact us
            </p>
        </div>

        <div class="plan__tab">
            <button class="plan__tab-btn" data-type="monthly">Bill Monthly</button>
            <button class="plan__tab-btn active" data-type="yearly">Bill Yearly</button>
        </div>

        <div class="plan__cards">
            <div class="plan__card">
                <h3 class="plan__card-title">Free</h3>
                <p class="plan__card-desc">Have a go and test your superpowers</p>

                <div class="plan__price">
                    <span class="plan__price-dollar">$</span>
                    <span class="plan__price-amount" data-monthly="0" data-yearly="0">0</span>
                </div>

                <div class="plan__benefits">
                    <ul class="plan__list">
                        <li><i class="fa-solid fa-check"></i> 2 Users</li>
                        <li><i class="fa-solid fa-check"></i> 2 Files</li>
                        <li><i class="fa-solid fa-check"></i> Public Share & Comments</li>
                        <li><i class="fa-solid fa-check"></i> Chat Support</li>
                        <li><i class="fa-solid fa-check"></i> New income apps</li>
                    </ul>
                    <button class="plan__btn">Signup for free</button>
                </div>
            </div>

            <div class="plan__card active">
                <div class="plan__circle"></div>

                <h3 class="plan__card-title">Pro</h3>
                <p class="plan__card-desc">Experiment the power <br> of infinite possibilities</p>

                <div class="plan__price">
                    <span class="plan__price-dollar">$</span>
                    <span class="plan__price-amount" data-monthly="8" data-yearly="8">8</span>
                </div>

                <div class="plan__save-badge">Save $50 a year</div>

                <div class="plan__benefits">
                    <ul class="plan__list">
                        <li><i class="fa-solid fa-check"></i> 4 Users</li>
                        <li><i class="fa-solid fa-check"></i> All apps</li>
                        <li><i class="fa-solid fa-check"></i> Unlimited editable exports</li>
                        <li><i class="fa-solid fa-check"></i> Folders and collaborations</li>
                        <li><i class="fa-solid fa-check"></i> All incoming apps</li>
                    </ul>
                    <button class="plan__btn">Go to pro</button>
                </div>
            </div>

            <div class="plan__card">
                <h3 class="plan__card-title">Business</h3>
                <p class="plan__card-desc">Unveil new superpowers <br> and join the Design Leaque</p>

                <div class="plan__price">
                    <span class="plan__price-dollar">$</span>
                    <span class="plan__price-amount" data-monthly="16" data-yearly="16">16</span>
                </div>

                <div class="plan__benefits">
                    <ul class="plan__list">
                        <li><i class="fa-solid fa-check"></i> All the features of pro plan</li>
                        <li><i class="fa-solid fa-check"></i> Account success Manager</li>
                        <li><i class="fa-solid fa-check"></i> Single Sign-On (SSO)</li>
                        <li><i class="fa-solid fa-check"></i> Co-conception program</li>
                        <li><i class="fa-solid fa-check"></i> Collaborationo soon</li>
                    </ul>
                    <button class="plan__btn">Goto Business</button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const tabButtons = document.querySelectorAll(".plan__tab-btn");
    const priceAmounts = document.querySelectorAll(".plan__price-amount");

    tabButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            tabButtons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            const type = btn.dataset.type;

            priceAmounts.forEach(price => {
                const newValue = price.getAttribute(`data-${type}`);
                price.textContent = newValue;
            });
        });
    });
</script>
