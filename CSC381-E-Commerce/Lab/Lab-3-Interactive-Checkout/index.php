<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Lab 3 - Interactive Checkout</title><link rel="stylesheet" href="style.css"></head>
<body><main class="form-card" style="width:min(100%,520px)">
<h1>Interactive Checkout</h1>
<div class="steps"><span id="s1" class="active">1. Address</span><span id="s2">2. eSewa</span><span id="s3">3. Review</span></div>
<section id="p1">
<label>Billing Address<textarea id="address" rows="3" placeholder="Minimum 5 characters" oninput="validateAddress()"></textarea></label>
<label>Email Address<input id="email" type="email" placeholder="name@domain.com" oninput="validateAddress()"></label>
<div class="actions"><button id="next1" onclick="go(2)" disabled>Next: eSewa →</button></div></section>
<section id="p2" class="hidden">
<label>eSewa ID (10 digits)<input id="esewa" maxlength="10" inputmode="numeric" placeholder="98XXXXXXXX" oninput="validateEsewa()"></label>
<div class="actions"><button class="back" onclick="go(1)">← Back</button><button id="next2" onclick="go(3)" disabled>Next: Review →</button></div></section>
<section id="p3" class="hidden">
<div class="summary"><b>Address:</b> <span id="rAddress"></span><br><b>Email:</b> <span id="rEmail"></span><br><b>eSewa ID:</b> <span id="rEsewa"></span></div>
<label>Email Signature<input id="signature" maxlength="100" placeholder="Type name (minimum 3 characters)" oninput="validateSignature()"></label>
<div id="signaturePreview" class="signature"></div>
<div class="actions"><button class="back" onclick="go(2)">← Back</button><button id="confirm" onclick="submitCheckout()" disabled>Confirm &amp; Pay</button></div></section>
<section id="p4" class="hidden center"><h2 class="success">✓ Checkout Details Saved!</h2><p>Saved into MySQL database.</p><button onclick="location.reload()">New Checkout</button></section>
<p id="message" role="status"></p><p class="note">Classroom simulation only: entering an eSewa ID does not verify or process a real eSewa payment.</p>
</main>
<script>
const $ = id => document.getElementById(id);
function go(step) {
  for (let i=1;i<=3;i++) { $('p'+i).classList.toggle('hidden',i!==step); $('s'+i).classList.toggle('active',i===step); }
  if(step===3){$('rAddress').textContent=$('address').value.trim();$('rEmail').textContent=$('email').value.trim();$('rEsewa').textContent=$('esewa').value;validateSignature();}
  $('message').textContent='';
}
function validateAddress(){
  const a=$('address').value.trim().length>=5;
  const e=/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($('email').value.trim());
  $('next1').disabled=!(a&&e);
}
function validateEsewa(){
  $('esewa').value=$('esewa').value.replace(/\D/g,'').slice(0,10);
  $('next2').disabled=!/^\d{10}$/.test($('esewa').value);
}
function validateSignature(){
  const v=$('signature').value.trim();$('signaturePreview').textContent=v?'✍ '+v:'';
  $('confirm').disabled=v.length<3;
}
async function submitCheckout(){
  $('confirm').disabled=true;$('message').textContent='Saving checkout...';
  try{
    const form=new FormData();
    form.append('address',$('address').value);form.append('email',$('email').value);
    form.append('esewa_id',$('esewa').value);form.append('signature',$('signature').value);
    const response=await fetch('save_checkout.php',{method:'POST',body:form});
    const result=await response.json();if(!response.ok)throw new Error(result.error||'Checkout failed.');
    $('p3').classList.add('hidden');$('p4').classList.remove('hidden');$('s3').classList.add('active');$('message').textContent='';
  }catch(error){$('message').textContent=error.message;validateSignature();}
}
</script></body></html>
