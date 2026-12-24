<?php
namespace AstroValidation;
function f150($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$l5 = $l2 >> (63 & 63);
$t0 = f2891(__sub64(($l2 ^ $l5), $l5), $l1);
$l4 = $t0;
do {
$t1 = ($l2 > -1);
if ($t1) { break 1; }
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t2 = (($l1 + $l4) & 0xFFFFFFFF); $t3 = 45; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
} while (false);
f2885(($l3 + 8) & 0xFFFFFFFF, $l1, 20, $l4);
$t4 = $l3 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l3 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f151($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = f2891($l2, $l1);
f2885(($l3 + 8) & 0xFFFFFFFF, $l1, 20, $t0);
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f152($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
f208(($l4 + 4) & 0xFFFFFFFF, $l1, 0, $l2, $l3);
$t0 = $l4 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l4 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) !== 1);
if ($t2) { break 1; }
$t3 = $l4 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l3, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l4 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 4; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f153($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
f179($l0, $l2);
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
__copy($__hbM, ((unpack('V', $__hbM, $t3)[1]) + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t4 = $l0 + 8; $t5 = ($l3 + $l2) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f154($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = f236($l2, $l1);
$t1 = $l0 + 4; $t2 = ($t0 - $l1) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f155($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 32; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1 + 32; $t3 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
$t4 = f214($l1);
$l1 = $t4;
$t5 = ($l1 === 0);
if ($t5) { break 1; }
$t6 = $l1 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 32; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l2 + 24; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
f215(($l2 + 4) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t12 = $l2 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
$t13 = $l3;
if ($t13) { break 2; }
f2988(1065572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1065588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l2 + 8; if ($t14 + 8 > $__hbN) __oob($t14);
$l5 = unpack('P', $__hbM, $t14)[1];
$t15 = $l2 + 40; $t16 = $l5; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l2 + 36; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
f177(($l2 + 4) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF);
$t19 = $l2 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l1 + 8; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 4; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l1; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$l1 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
$l4 = ($l3 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$l1 = ((($l3 + (__mul32($l1, 12))) & 0xFFFFFFFF) + 268) & 0xFFFFFFFF;
} while (false);
$t25 = $l0 + 4; $t26 = $l4; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = $l1; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f156($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = f157();
$l1 = $t0;
$t1 = $l1 + 402; $t2 = 0; if ($t1 + 2 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l1 + 264; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f157() {
$l0 = 0;
do {
$t0 = f211();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
f2941(8, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
}

function f158($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = f159();
$l4 = $t0;
$t1 = $l4 + 408; $t2 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 402; $t4 = 0; if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l4 + 264; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = ($l1 === 0);
if ($t7) { break 1; }
f160(($l3 + 8) & 0xFFFFFFFF, $l4, $l1);
$t8 = $l3 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l3 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 4; $t13 = $l4; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2988(1065380);
throw new \RuntimeException('wasm trap: unreachable');
}

function f159() {
$l0 = 0;
do {
$t0 = f210();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
f2941(8, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
}

function f160($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 12; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 16; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 402; if ($t4 + 2 > $__hbN) __oob($t4);
$l4 = (ord($__hbM[$t4]) | (ord($__hbM[$t4 + 1]) << 8));
$t5 = $l3 + 28; $t6 = 0; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l3 + 24; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 20; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f161(($l3 + 12) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f161($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l0 = ((((($l2 << (2 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$t2 = $l1 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
do {
while (true) {
$t4 = $l4 & 1;
if ($t4) { break 2; }
$t5 = ($l2 > $l1);
if ($t5) { break 2; }
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = $l4 + 400; $t8 = $l2; if ($t7 + 2 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255);
$t9 = $l4 + 264; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f162($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 402; if ($t1 + 2 > $__hbN) __oob($t1);
$t2 = (((ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8))) < 11);
if ($t2) { break 1; }
$l6 = ($l4 + 80) & 0xFFFFFFFF;
$l7 = ($l4 + 84) & 0xFFFFFFFF;
$l8 = 4;
do {
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l9 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l9 < 5);
if ($t4) { break 1; }
$l10 = ($l4 + 88) & 0xFFFFFFFF;
$l11 = ($l4 + 92) & 0xFFFFFFFF;
$l8 = $l9;
do {
do {
do {
$t5 = ($l9 + 4294967291) & 0xFFFFFFFF;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 2; } else { break 1; }
} while (false);
$l9 = ($l9 + 4294967289) & 0xFFFFFFFF;
$l8 = 6;
break 2;
} while (false);
$l9 = 0;
$l8 = 5;
} while (false);
$l6 = $l10;
$l7 = $l11;
} while (false);
$t6 = $l4 + 12; $t7 = $l8; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 4; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l4 + 8; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
f163(($l4 + 40) & 0xFFFFFFFF, ($l4 + 4) & 0xFFFFFFFF);
$t13 = $l4 + 24; $t14 = $l9; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l7; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l4 + 20; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l6; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l4 + 16; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
f164(($l4 + 28) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, $l2, $l3);
$t21 = $l4 + 28; if ($t21 + 8 > $__hbN) __oob($t21);
$l12 = unpack('P', $__hbM, $t21)[1];
$t22 = $l4 + 36; if ($t22 + 4 > $__hbN) __oob($t22);
$l1 = unpack('V', $__hbM, $t22)[1];
__copy($__hbM, $l0, ($l4 + 40) & 0xFFFFFFFF, 56);
$t23 = $l0 + 64; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 56; $t26 = $l12; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
break 2;
} while (false);
f164(($l4 + 28) & 0xFFFFFFFF, $l1, $l2, $l3);
$t27 = $l0; $t28 = 4294967295; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 36; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l0 + 64; $t31 = unpack('V', $__hbM, $t29)[1]; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 28; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l0 + 56; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
} while (false);
$__hbG0 = ($l4 + 96) & 0xFFFFFFFF;
}

function f163($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = f157();
$l2 = $t0;
$t1 = $l2 + 402; $t2 = 0; if ($t1 + 2 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l2 + 264; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f170($l0, $l1, $l2);
$t5 = $l0 + 52; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 48; $t8 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0 + 40; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
}

function f164($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 402; if ($t1 + 2 > $__hbN) __oob($t1);
$l5 = (((ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8))) + 1) & 0xFFFFFFFF;
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
f189(($l4 + 268) & 0xFFFFFFFF, $l5, $l6, $l2);
f190($l4, $l5, $l6, $l3);
$t3 = $l4 + 402; $t4 = $l5; if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l0 + 8; $t6 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 4; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f165($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l6;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l5 !== (($l7 + 4294967295) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 402; if ($t3 + 2 > $__hbN) __oob($t3);
$t4 = (((ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8))) < 11);
if ($t4) { break 2; }
$l8 = ($l6 + 64) & 0xFFFFFFFF;
$l9 = ($l6 + 68) & 0xFFFFFFFF;
$l10 = 4;
do {
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l1 < 5);
if ($t6) { break 1; }
$l11 = ($l6 + 72) & 0xFFFFFFFF;
$l12 = ($l6 + 76) & 0xFFFFFFFF;
$l10 = $l1;
do {
do {
do {
$t7 = ($l1 + 4294967291) & 0xFFFFFFFF;
if ($t7 === 0) { break 4; } elseif ($t7 === 1) { break 2; } else { break 1; }
} while (false);
$l1 = ($l1 + 4294967289) & 0xFFFFFFFF;
$l10 = 6;
break 2;
} while (false);
$l1 = 0;
$l10 = 5;
} while (false);
$l8 = $l11;
$l9 = $l12;
} while (false);
$t8 = $l6 + 20; $t9 = $l10; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6 + 16; $t11 = $l7; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l6 + 12; $t13 = $l5; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
f166(($l6 + 24) & 0xFFFFFFFF, ($l6 + 12) & 0xFFFFFFFF);
$t14 = $l6 + 92; $t15 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l9; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l6 + 88; $t18 = unpack('V', $__hbM, $t16)[1]; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l6 + 84; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
f167(($l6 + 84) & 0xFFFFFFFF, $l2, $l3, $l4, $l6);
__copy($__hbM, $l0, ($l6 + 24) & 0xFFFFFFFF, 56);
break 3;
} while (false);
f2953(1065396, 53, 1065452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f167($l1, $l2, $l3, $l4, $l6);
$t22 = $l0; $t23 = 4294967295; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$__hbG0 = ($l6 + 96) & 0xFFFFFFFF;
}

function f166($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 402; if ($t1 + 2 > $__hbN) __oob($t1);
$l4 = (ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8));
$t2 = f159();
$l5 = $t2;
$t3 = $l5 + 402; $t4 = 0; if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l5 + 264; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
f170(($l2 + 8) & 0xFFFFFFFF, $l1, $l5);
$t7 = $l5 + 402; if ($t7 + 2 > $__hbN) __oob($t7);
$l6 = (ord($__hbM[$t7]) | (ord($__hbM[$t7 + 1]) << 8));
$l7 = ($l6 + 1) & 0xFFFFFFFF;
do {
$t8 = ($l6 > 11);
if ($t8) { break 1; }
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
f171(((($l3 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 412) & 0xFFFFFFFF, ($l4 - $l6) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF, $l7);
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
f160($l2, $l5, $l1);
$t11 = $l2; if ($t11 + 8 > $__hbN) __oob($t11);
$l8 = unpack('P', $__hbM, $t11)[1];
$t12 = $l0 + 44; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 40; $t15 = $l3; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
__copy($__hbM, $l0, ($l2 + 8) & 0xFFFFFFFF, 40);
$t16 = $l0 + 48; $t17 = $l8; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2958(0, $l7, 12, 1065468);
throw new \RuntimeException('wasm trap: unreachable');
}

function f167($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 402; if ($t1 + 2 > $__hbN) __oob($t1);
$l6 = (ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8));
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = unpack('V', $__hbM, $t2)[1];
f189(($l5 + 268) & 0xFFFFFFFF, $l7, $l8, $l1);
f190($l5, $l7, $l8, $l2);
$l1 = ($l6 + 2) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
f188(($l5 + 408) & 0xFFFFFFFF, $l1, $l8, $l3);
$t3 = $l5 + 402; $t4 = $l7; if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
f181($l0, $l8, $l1);
}

function f168($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__hbG0 - 144) & 0xFFFFFFFF;
$__hbG0 = $l6;
f162(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
do {
do {
$t0 = $l6 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l6 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l6 + 60; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
__copy($__hbM, ($l6 + 104) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, 40);
$t4 = $l6 + 80; if ($t4 + 4 > $__hbN) __oob($t4);
$l8 = unpack('V', $__hbM, $t4)[1];
$t5 = $l6 + 72; if ($t5 + 4 > $__hbN) __oob($t5);
$l9 = unpack('V', $__hbM, $t5)[1];
$t6 = $l6 + 76; if ($t6 + 4 > $__hbN) __oob($t6);
$l10 = unpack('V', $__hbM, $t6)[1];
$t7 = $l6 + 64; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = unpack('V', $__hbM, $t7)[1];
$t8 = $l6 + 68; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$l11 = ($l6 + 120) & 0xFFFFFFFF;
while (true) {
do {
$t9 = $l3 + 264; if ($t9 + 4 > $__hbN) __oob($t9);
$l12 = unpack('V', $__hbM, $t9)[1];
$t10 = $l12;
if ($t10) { break 1; }
__copy($__hbM, ($l6 + 16) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF, 40);
$t11 = $l6 + 68; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 64; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l6 + 60; $t16 = $l7; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l6 + 56; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4; if ($t19 + 4 > $__hbN) __oob($t19);
$l3 = unpack('V', $__hbM, $t19)[1];
$t20 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$l7 = unpack('V', $__hbM, $t20)[1];
$t21 = ($l7 === 0);
if ($t21) { break 4; }
$t22 = $l3 + 4; if ($t22 + 4 > $__hbN) __oob($t22);
f158(($l6 + 8) & 0xFFFFFFFF, $l7, unpack('V', $__hbM, $t22)[1]);
$t23 = $l6 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$l7 = unpack('V', $__hbM, $t23)[1];
$t24 = $l6 + 12; if ($t24 + 4 > $__hbN) __oob($t24);
$l12 = unpack('V', $__hbM, $t24)[1];
$t25 = $l3 + 4; $t26 = $l12; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3; $t28 = $l7; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l6 + 96; $t30 = $l12; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l6 + 92; $t32 = $l7; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
f169(($l6 + 92) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF, $l2, $l1);
break 5;
} while (false);
$t33 = $l3 + 400; if ($t33 + 2 > $__hbN) __oob($t33);
$t34 = $l6 + 100; $t35 = (ord($__hbM[$t33]) | (ord($__hbM[$t33 + 1]) << 8)); if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l6 + 96; $t37 = ($l7 + 1) & 0xFFFFFFFF; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l6 + 92; $t39 = $l12; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
f165(($l6 + 16) & 0xFFFFFFFF, ($l6 + 92) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF, $l11, $l2, $l1);
$t40 = $l6 + 16; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = ((unpack('V', $__hbM, $t40)[1]) === 4294967295);
if ($t41) { break 4; }
$t42 = $l6 + 56; if ($t42 + 4 > $__hbN) __oob($t42);
$l3 = unpack('V', $__hbM, $t42)[1];
$t43 = $l6 + 60; if ($t43 + 4 > $__hbN) __oob($t43);
$l7 = unpack('V', $__hbM, $t43)[1];
__copy($__hbM, ($l6 + 104) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, 40);
$t44 = $l6 + 64; if ($t44 + 4 > $__hbN) __oob($t44);
$l2 = unpack('V', $__hbM, $t44)[1];
$t45 = $l6 + 68; if ($t45 + 4 > $__hbN) __oob($t45);
$l1 = unpack('V', $__hbM, $t45)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l6 + 80; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('V', $__hbM, $t46)[1]; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l6 + 72; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l0; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
break 3;
} while (false);
f2988(1065556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = $l0 + 8; $t53 = $l8; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0 + 4; $t55 = $l10; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = $l9; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
} while (false);
$__hbG0 = ($l6 + 144) & 0xFFFFFFFF;
}

function f169($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l4 !== (((unpack('V', $__hbM, $t0)[1]) + 4294967295) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 402; if ($t3 + 2 > $__hbN) __oob($t3);
$l4 = (ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8));
$t4 = ($l4 >= 11);
if ($t4) { break 2; }
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$t5 = $l0 + 402; $t6 = $l5; if ($t5 + 2 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255);
$l6 = ($l0 + (__mul32($l4, 12))) & 0xFFFFFFFF;
$t7 = $l1 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l6 + 276; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l6 + 268; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$l4 = ($l0 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l4 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2 + 16; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l4 + 16; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = (($l0 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 408; $t23 = $l3; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 400; $t25 = $l5; if ($t24 + 2 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255);
$t26 = $l3 + 264; $t27 = $l0; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
return;
} while (false);
f2953(1065668, 48, 1065716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1065620, 32, 1065732);
throw new \RuntimeException('wasm trap: unreachable');
}

function f170($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 402; if ($t2 + 2 > $__hbN) __oob($t2);
$l5 = (ord($__hbM[$t2]) | (ord($__hbM[$t2 + 1]) << 8));
$l6 = (($l4 ^ 4294967295) + $l5) & 0xFFFFFFFF;
$t3 = $l2 + 402; $t4 = $l6; if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
$l7 = ($l1 + 268) & 0xFFFFFFFF;
$l8 = ($l7 + (__mul32($l4, 12))) & 0xFFFFFFFF;
$t5 = $l8 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l3 + 16; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l8; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l3 + 8; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$l8 = ($l1 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t11 = $l8 + 16; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l3 + 40; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l8 + 8; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l3 + 32; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l8; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l3 + 24; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
do {
$t20 = ($l6 < 12);
if ($t20) { break 1; }
f2958(0, $l6, 11, 1065604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = ($l5 - $l8) & 0xFFFFFFFF;
f191(($l7 + (__mul32($l8, 12))) & 0xFFFFFFFF, $l5, ($l2 + 268) & 0xFFFFFFFF, $l6);
f192(($l1 + (__mul32($l8, 24))) & 0xFFFFFFFF, $l5, $l2, $l6);
$t21 = $l1 + 402; $t22 = $l4; if ($t21 + 2 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255);
$t23 = $l3 + 8; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l3 + 16; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l0 + 8; $t28 = unpack('V', $__hbM, $t26)[1]; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 24; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l0 + 16; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l3 + 32; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l0 + 24; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l3 + 40; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l0 + 32; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f171($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__hbM, $l2, $l0, $l1);
} while (false);
return;
} while (false);
f2953(1065500, 40, 1065540);
throw new \RuntimeException('wasm trap: unreachable');
}

function f172($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
while (true) {
$t0 = $l4 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l5 = 0;
f148($l4, ($l4 + 8) & 0xFFFFFFFF, $l3, 0);
$t4 = $l4 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
do {
do {
$t5 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) !== 1);
if ($t6) { break 1; }
$t7 = $l2;
if ($t7) { break 2; }
$l5 = 1;
$l2 = 0;
} while (false);
$t8 = $l0 + 12; $t9 = $l6; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 8; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t16 = (($l1 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 408; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f173($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
$t0 = $l1 + 264; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 400; if ($t2 + 2 > $__hbN) __oob($t2);
$t3 = $l0 + 8; $t4 = (ord($__hbM[$t2]) | (ord($__hbM[$t2 + 1]) << 8)); if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = ($l2 + 1) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
} while (false);
$t7 = $l0; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f174($l1, 8, ($l2) ? 456 : 408);
}

function f174($l0, $l1, $l2) {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f139($l0, $l2, $l1);
} while (false);
}

function f175($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
f173(($l1 + 4) & 0xFFFFFFFF, $l2, $l0);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = $l1 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f176($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
do {
do {
while (true) {
$t3 = $l4 + 402; if ($t3 + 2 > $__hbN) __oob($t3);
$t4 = ($l3 < ((ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8))));
if ($t4) { break 2; }
f173(($l2 + 4) & 0xFFFFFFFF, $l4, $l1);
do {
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
continue 2;
} while (false);
break;
}
$t9 = $l0; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = $l2 + 12; $t12 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 8; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 4; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
f177($l0, ($l2 + 4) & 0xFFFFFFFF);
$t17 = $l0 + 20; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 16; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 12; $t22 = $l4; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f177($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1;
if ($t3) { break 1; }
$l1 = ($l2 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ((($l3 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 412) & 0xFFFFFFFF;
while (true) {
$t4 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$l2 = ($l3 + 408) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t5 = $l1;
if ($t5) { continue 1; }
break;
}
$l1 = 0;
} while (false);
$t6 = $l0 + 8; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = 0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f178($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f193($l0, $l2, $l1, 8, 24);
} while (false);
}

function f179($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f193($l0, $l2, $l1, 1, 1);
} while (false);
}

function f180($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
f176(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 20; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l0; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l2 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 40; $t10 = $l0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 8; if ($t11 + 8 > $__hbN) __oob($t11);
$l3 = unpack('P', $__hbM, $t11)[1];
$t12 = $l2 + 32; $t13 = $l3; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l1 + 8; $t15 = $l0; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; $t17 = $l3; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2988(1065484);
throw new \RuntimeException('wasm trap: unreachable');
}

function f181($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l3 = (($l2 > $l1)) ? $l2 : $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$l2 = ((((($l1 << (2 & 31)) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
do {
while (true) {
$t1 = ($l3 === $l1);
if ($t1) { break 2; }
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 400; $t4 = $l1; if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l0 + 264; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f182($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; $t1 = 1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 4; $t5 = __divu((((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF), 24); if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f183($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l0 = 0;
$l2 = 0;
break 2;
} while (false);
$t2 = $l1 + 36; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 32; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 20; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 16; $t9 = 0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = $l1 + 40; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 24; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$l0 = 1;
} while (false);
$t16 = $l1 + 44; $t17 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 28; $t19 = $l0; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 12; $t21 = $l0; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
f218(($l1 + 12) & 0xFFFFFFFF);
$__hbG0 = ($l1 + 48) & 0xFFFFFFFF;
}

function f184($l0) {
f206($l0, 1, 1);
}

function f185($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
f145($l0);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f186($l0) {
f206($l0, 8, 24);
}

function f187($l0) {
throw new \RuntimeException('wasm trap: unreachable');
}

function f188($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
do {
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = ($l1 <= $l4);
if ($t0) { break 1; }
$l1 = ((($l1 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__hbM, ($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l0 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1);
} while (false);
$t2 = (($l0 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t3 = $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f189($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
do {
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = ($l1 <= $l4);
if ($t0) { break 1; }
$l1 = __mul32((($l1 + ($l2 ^ 4294967295)) & 0xFFFFFFFF), 12);
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__hbM, ($l0 + (__mul32($l4, 12))) & 0xFFFFFFFF, ($l0 + (__mul32($l2, 12))) & 0xFFFFFFFF, $l1);
} while (false);
$l2 = ($l0 + (__mul32($l2, 12))) & 0xFFFFFFFF;
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l2; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
}

function f190($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
do {
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = ($l1 <= $l4);
if ($t0) { break 1; }
$l1 = __mul32((($l1 + ($l2 ^ 4294967295)) & 0xFFFFFFFF), 24);
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__hbM, ($l0 + (__mul32($l4, 24))) & 0xFFFFFFFF, ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF, $l1);
} while (false);
$l2 = ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t2 = $l3 + 16; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l2 + 16; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l3 + 8; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l2 + 8; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l3; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l2; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
}

function f191($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$l1 = __mul32($l1, 12);
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__hbM, $l2, $l0, $l1);
} while (false);
return;
} while (false);
f2953(1065500, 40, 1065540);
throw new \RuntimeException('wasm trap: unreachable');
}

function f192($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$l1 = __mul32($l1, 24);
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__hbM, $l2, $l0, $l1);
} while (false);
return;
} while (false);
f2953(1065500, 40, 1065540);
throw new \RuntimeException('wasm trap: unreachable');
}

function f193($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f194(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
$t0 = $l5 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l5 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
f2937($l4, unpack('V', $__hbM, $t2)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f194($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
do {
do {
$t0 = $l5;
if ($t0) { break 1; }
break 2;
} while (false);
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
$t1 = ($l2 < $l3);
if ($t1) { break 1; }
$l7 = (($l5 === 1)) ? 8 : ((($l5 < 1025)) ? 4 : 1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = ((unpack('V', $__hbM, $t2)[1]) << (1 & 31)) & 0xFFFFFFFF;
$l8 = (($l8 > $l2)) ? $l8 : $l2;
$l7 = (($l7 > $l8)) ? $l7 : $l8;
f207(($l6 + 4) & 0xFFFFFFFF, $l1, $l7, $l4, $l5);
do {
$t3 = $l6 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l6 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
$t6 = $l6 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
break 2;
} while (false);
$t7 = $l6 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1; $t9 = $l7; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 4; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$l7 = 4294967295;
} while (false);
$t12 = $l0 + 4; $t13 = $l8; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l7; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l6 + 16) & 0xFFFFFFFF;
}

function f195($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
f143(($l4 + 4) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t0 = $l4 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l4 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l4 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = ((unpack('V', $__hbM, $t2)[1]) + (__mul32((unpack('V', $__hbM, $t3)[1]), 24))) & 0xFFFFFFFF;
$t4 = $l2; if ($t4 + 8 > $__hbN) __oob($t4);
$l5 = unpack('P', $__hbM, $t4)[1];
$t5 = $l3; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l2; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0; $t9 = $l5; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l2 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
$l5 = unpack('P', $__hbM, $t10)[1];
$t11 = $l3 + 8; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l2 + 8; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l5; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 16; if ($t16 + 8 > $__hbN) __oob($t16);
$l5 = unpack('P', $__hbM, $t16)[1];
$t17 = $l3 + 16; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l2 + 16; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l0 + 16; $t21 = $l5; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
break 2;
} while (false);
$t22 = f203(($l4 + 4) & 0xFFFFFFFF, $l3);
$t23 = $l0; $t24 = 255; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f196($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f194(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 8, 24);
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l0, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f197($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f152(($l2 + 8) & 0xFFFFFFFF, $l1, 8, 24);
$t0 = $l2 + 8; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$t1 = $l0 + 8; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l3; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f198($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f142();
do {
$t1 = $l3;
if ($t1) { break 1; }
$t2 = f138($l2, $l1);
$l1 = $t2;
break 2;
} while (false);
$t3 = f141($l2, $l1);
$l1 = $t3;
} while (false);
$t4 = $l0 + 4; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f199($l0, $l1, $l2) {
f200($l0, $l1, ($l1 + $l2) & 0xFFFFFFFF);
}

function f200($l0, $l1, $l2) {
f153($l0, $l1, ($l2 - $l1) & 0xFFFFFFFF);
}

function f201($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l1 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
f168(($l3 + 12) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, $l1, $l2, ($l1 + 12) & 0xFFFFFFFF, $l3);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
f156($l3);
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4 + 4; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4; $t8 = $l5; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 24; $t10 = $l5; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 28; $t12 = 0; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
f202(($l3 + 12) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t13 = $l0 + 12; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 20; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 12; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l4 + 8; $t23 = ((unpack('V', $__hbM, $t21)[1]) + 1) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

