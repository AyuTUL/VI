<?php session_start();
$signedIn = isset($_SESSION['user_id']); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nepali Tax Calculator</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <section id="auth" class="auth-card" <?= $signedIn ? 'hidden' : '' ?>>
        <h1 id="auth-title">Welcome back</h1>
        <p id="auth-copy">Sign in to continue to your tax workspace.</p>
        <div class="auth-switch"><button type="button" data-auth-mode="citizen">Citizen</button><button type="button" data-auth-mode="admin">Admin</button></div>
        <form id="auth-form"><label id="name-field" hidden>Full name<input name="name" autocomplete="name"></label><label>Email address<input name="email" type="email" required autocomplete="username"></label><label>Password<input name="password" type="password" required minlength="8" autocomplete="current-password"></label>
            <div class="actions"><button type="submit">Sign in</button><button type="button" id="register-toggle">Create citizen account</button></div>
            <p id="auth-status" class="note" role="status"></p>
        </form>
    </section>
    <div id="app-shell" <?= $signedIn ? '' : 'hidden' ?>>
        <header>
            <h1>Nepali Tax Calculator</h1>
            <p><strong id="fy"></strong> · <span id="period"></span></p>
        </header>
        <nav aria-label="Workspace">
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <button type="button" data-tab="users" aria-current>Manage Users</button><button type="button" data-tab="edit-slabs">Edit Tax Slabs</button><button type="button" data-tab="reports">Usage Reports</button>
            <?php else: ?>
                <button type="button" data-tab="income" aria-current>Income Tax</button><button type="button" data-tab="vat">VAT</button><button type="button" data-tab="business">Business Tax</button><button type="button" data-tab="sources">Tax Info / Sources</button><button type="button" data-tab="history">History</button><button type="button" data-tab="slabs">Tax Slabs</button>
            <?php endif; ?>
            <span class="signed-in">Signed in: <?= htmlspecialchars($_SESSION['name'] ?? '', ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($_SESSION['role'] ?? '', ENT_QUOTES, 'UTF-8') ?></span><button type="button" id="sign-out">Sign out</button>
        </nav>
        <main>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <section id="users" data-current-user="<?= (int)$_SESSION['user_id'] ?>">
                    <h2>Manage Users</h2>
                    <p>View accounts, change roles, or remove accounts.</p>
                    <div id="user-list" aria-live="polite"></div>
                </section>
                <section id="edit-slabs" hidden>
                    <h2>Edit Tax Slabs</h2>
                    <p>Set marginal bands for FY 2083/84. Use a blank upper limit for the final band.</p>
                    <form id="slab-form">
                        <div id="slab-editor"></div>
                        <div class="actions"><button type="button" id="add-slab">Add band</button><button type="submit">Save tax slabs</button></div>
                        <p id="slab-status" role="status"></p>
                    </form>
                </section>
                <section id="reports" hidden>
                    <h2>Monthly Usage Reports</h2>
                    <p>Saved calculations by month and calculator.</p><button type="button" id="refresh-reports">Refresh</button> <button type="button" class="print">Print report</button>
                    <div id="report-list" aria-live="polite"></div>
                </section>
            <?php else: ?>
                <section id="income">
                    <h2>Personal Income Tax</h2>
                    <p>Resident individuals. Single and married use the same slabs this year, so marital status is not asked. Salaried: enter yearly pay. Self-employed: enter yearly profit after business expenses.</p>
                    <form data-calc="income" novalidate><label>Income type<select name="type">
                                <option value="salaried">Salaried / employment</option>
                                <option value="self">Self-employed / individual business</option>
                            </select></label><label>Annual gross income (NPR)<input name="gross" inputmode="decimal" autocomplete="off"></label><label>Retirement scheme<select name="fund">
                                <option value="none">None, or other approved fund (PF/CIT)</option>
                                <option value="ssf">Social Security Fund (SSF)</option>
                                <option value="pension">Pension Fund</option>
                            </select></label><label>Annual retirement contribution (NPR)<input name="contribution" inputmode="decimal" autocomplete="off"></label><label>Life insurance premium<input name="life" inputmode="decimal" autocomplete="off"></label><label>Health insurance premium<input name="health" inputmode="decimal" autocomplete="off"></label><label>Private building insurance premium<input name="building" inputmode="decimal" autocomplete="off"></label><label class="check"><input type="checkbox" name="registered"> Self-employed: registered sole proprietorship</label><label class="check"><input type="checkbox" name="female"> Salaried woman with employment income only</label>
                        <div class="actions"><button type="submit">Calculate</button><button type="reset">Reset</button></div>
                    </form>
                    <div id="income-result" class="result" aria-live="polite"></div>
                </section>
                <section id="vat" hidden>
                    <h2>VAT Calculator</h2>
                    <p>Add VAT to a price, or take VAT out of a total.</p>
                    <form data-calc="vat" novalidate><label>Mode<select name="mode">
                                <option value="exclusive">Amount excludes VAT</option>
                                <option value="inclusive">Amount includes VAT</option>
                            </select></label><label>Amount (NPR)<input name="amount" inputmode="decimal" autocomplete="off"></label><label>Rate<select name="rateType">
                                <option value="standard">Standard 13%</option>
                                <option value="custom">Custom rate</option>
                            </select></label><label>Custom rate % (used only if Custom)<input name="rate" inputmode="decimal" autocomplete="off"></label>
                        <div class="actions"><button type="submit">Calculate</button><button type="reset">Reset</button></div>
                    </form>
                    <div id="vat-result" class="result" aria-live="polite"></div>
                </section>
                <section id="business" hidden>
                    <h2>Business Tax</h2>
                    <p>Simplified estimate for a sole proprietorship or a general private limited company.</p>
                    <form data-calc="business" novalidate><label>Business category<select name="category">
                                <option value="sole">Sole proprietorship</option>
                                <option value="company">Private limited company (general)</option>
                            </select></label><label>Annual gross revenue<input name="revenue" inputmode="decimal" autocomplete="off"></label><label>Annual expenses<input name="expenses" inputmode="decimal" autocomplete="off"></label><label>Non-deductible expenses included above (optional)<input name="addBack" inputmode="decimal" autocomplete="off"></label><label class="check"><input type="checkbox" name="registered"> Sole proprietorship is registered (no 1% on first band)</label>
                        <div class="actions"><button type="submit">Calculate</button><button type="reset">Reset</button></div>
                    </form>
                    <div id="business-result" class="result" aria-live="polite"></div>
                </section>
                <section id="sources" hidden>
                    <h2>Tax Information / Sources</h2>
                    <p>Tax rules and source references.</p>
                    <div class="scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Rule</th>
                                    <th>FY</th>
                                    <th>Value</th>
                                    <th>Source</th>
                                    <th>Section</th>
                                    <th>Secondary review date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="source-rows"></tbody>
                        </table>
                    </div>
                    <p><a href="https://mof.gov.np/">Ministry of Finance</a> · <a href="https://lawcommission.gov.np/">Nepal Law Commission</a></p>
                </section>
                <section id="history" hidden>
                    <h2>Calculation History</h2>
                    <p>Calculation history is visible to all accounts.</p>
                    <button type="button" id="refresh-history">Refresh</button>
                    <div id="history-list" aria-live="polite"></div>
                </section>
                <section id="slabs" hidden>
                    <h2>Personal Income Tax Slabs</h2>
                    <p id="slab-year"></p>
                    <div class="scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Taxable income band</th>
                                    <th>Marginal rate</th>
                                </tr>
                            </thead>
                            <tbody id="slab-rows"></tbody>
                        </table>
                    </div>
                    <p class="note">The first band may be waived for qualifying taxpayers. Check Tax Info / Sources for limitations.</p>
                </section>
            <?php endif; ?>
        </main>
        <!-- order matters: each file uses names from the files before it -->
        <script src="js/tax-rules.js"></script>
        <script src="js/utils.js"></script>
        <script src="js/income-tax.js"></script>
        <script src="js/vat.js"></script>
        <script src="js/business-tax.js"></script>
        <script src="js/app.js"></script>
        <script src="js/history.js"></script>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?><script src="js/admin.js"></script><?php endif; ?>
        <script src="js/auth.js"></script>
    </div>
</body>

</html>
