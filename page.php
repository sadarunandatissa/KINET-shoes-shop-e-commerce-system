<?php $pages=['faq'=>['FAQ','<p><b>How long is delivery?</b> 3–5 working days.</p><p><b>Can I return shoes?</b> Yes, within 14 days if unworn.</p><p><b>How do I track my order?</b> Use the Track Order page with your order ID.</p>'],
'shipping'=>['Shipping Policy','<p>Free shipping on orders over LKR 25,000. Otherwise a flat LKR 450 fee. Delivery takes 3–5 working days island-wide.</p>'],
'returns'=>['Return Policy','<p>Unworn items in original packaging can be returned within 14 days. Refunds go to the original payment method.</p>'],
'privacy'=>['Privacy Policy','<p>We collect only the data needed to process orders and never sell personal information. Contact us to request deletion.</p>'],
'terms'=>['Terms & Conditions','<p>By using KINET you agree to our pricing, payment, shipping and return terms. Prices are in LKR.</p>'],
'size-guide'=>['Size Guide','<table><tr><th>EU</th><th>Foot length (cm)</th></tr><tr><td>39</td><td>24.5</td></tr><tr><td>40</td><td>25.0</td></tr><tr><td>41</td><td>25.5</td></tr><tr><td>42</td><td>26.0</td></tr><tr><td>43</td><td>27.0</td></tr></table>']];
$pg=$pages[$_GET['p']??'']??null;if(!$pg){http_response_code(404);exit('Not found');}$title=$pg[0];require 'includes/header.php';echo '<h1>'.e($pg[0]).'</h1>'.$pg[1];require 'includes/footer.php';
