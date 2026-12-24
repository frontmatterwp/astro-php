<?php
namespace AstroValidation;
function f2657($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$l0 = (((unpack('V', $__hbM, $t1)[1]) - $l3) & 0xFFFFFFFF) >> (2 & 31);
$l0 = (($l2 < $l0)) ? $l2 : $l0;
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$l2 = ((unpack('V', $__hbM, $t3)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
do {
while (true) {
$t6 = ($l0 === 0);
if ($t6) { break 2; }
$t7 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l2; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1; $t11 = $l4; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f2658($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
f2957(1106304, 19, 1106088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = ($l1 + $l3) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f2659($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f1769($l0);
} while (false);
}

function f2660($l0) {
f1451($l0);
f1815($l0);
}

function f2661($l0) {
f2662($l0);
f2663(($l0 + 28) & 0xFFFFFFFF);
}

function f2662($l0) {
f2828($l0, 4, 16);
}

function f2663($l0) {
f2646($l0, $l0, 8, 8);
}

function f2664($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
do {
do {
do {
do {
do {
$t2 = ($l2 < $l4);
if ($t2) { break 1; }
$t3 = ($l7 !== $l1);
if ($t3) { break 1; }
$t4 = $l2 & (($l2 + 4294967295) & 0xFFFFFFFF);
if ($t4) { break 2; }
$l8 = ($l5 - $l3) & 0xFFFFFFFF;
$t5 = ($l8 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t5) { break 2; }
$t6 = ($l8 > $l1);
if ($t6) { break 1; }
$l2 = (($l7 - $l8) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t7 = $l6; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ($l2 < (unpack('V', $__hbM, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l6 + 16; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = ($l3 === 0);
if ($t11) { break 5; }
break 4;
} while (false);
do {
$t12 = ($l5 > $l7);
if ($t12) { break 1; }
$l2 = (($l7 - $l5) & 0xFFFFFFFF) & ((0 - $l4) & 0xFFFFFFFF);
$t13 = $l6; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l6 + 16; $t16 = $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
break 3;
} while (false);
$t17 = f2853($l0, $l4, $l5);
$l2 = $t17;
$t18 = $l2;
if ($t18) { break 2; }
} while (false);
f2941($l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = ($l3 === 0);
if ($t19) { break 2; }
} while (false);
__copy($__hbM, $l2, $l1, $l3);
} while (false);
return $l2;
}

function f2665($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = ($l1 < 17);
if ($t0) { break 1; }
$l4 = (($l1 + 4294967295) & 0xFFFFFFFF) & 2147483632;
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
$l5 = 0;
do {
while (true) {
$l9 = $l8;
$t1 = ($l4 === $l5);
if ($t1) { break 2; }
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = (($l6 + 8) & 0xFFFFFFFF); if ($t2 + 8 > $__hbN) __oob($t2);
$l8 = (unpack('P', $__hbM, $t2)[1]) ^ -6626703657320631856;
$t3 = $l6; if ($t3 + 8 > $__hbN) __oob($t3);
$l7 = (unpack('P', $__hbM, $t3)[1]) ^ $l7;
$l8 = (__rotl64((__mul64(($l8 & 4294967295), (__shru64($l7, 32)))), 32)) ^ (__mul64((__shru64($l8, 32)), ($l7 & 4294967295)));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l7 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f678(($l3 + 16) & 0xFFFFFFFF, ($l1 + 4294967280) & 0xFFFFFFFF, $l0, $l1, 1106176);
$t4 = $l3 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l5 <= 7);
if ($t5) { break 3; }
$t6 = ($l5 <= 15);
if ($t6) { break 4; }
$t7 = $l3 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$l8 = (unpack('P', $__hbM, $t8)[1]) ^ $l9;
$t9 = $l5; if ($t9 + 8 > $__hbN) __oob($t9);
$l7 = (unpack('P', $__hbM, $t9)[1]) ^ $l7;
break 2;
} while (false);
do {
do {
do {
$t10 = ($l1 > 7);
if ($t10) { break 1; }
$t11 = ($l1 > 3);
if ($t11) { break 2; }
$t12 = $l1;
if ($t12) { break 3; }
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
break 4;
} while (false);
$t13 = $l0; if ($t13 + 8 > $__hbN) __oob($t13);
$l8 = unpack('P', $__hbM, $t13)[1];
f678($l3, ($l1 + 4294967288) & 0xFFFFFFFF, $l0, $l1, 1106256);
$t14 = $l3 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t14)[1]) !== 8);
if ($t15) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t16 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (unpack('V', $__hbM, $t16)[1]); if ($t17 + 8 > $__hbN) __oob($t17);
$l8 = (unpack('P', $__hbM, $t17)[1]) ^ 1376283091369227076;
break 3;
} while (false);
$t18 = $l0; if ($t18 + 4 > $__hbN) __oob($t18);
$l8 = unpack('V', $__hbM, $t18)[1];
f678(($l3 + 8) & 0xFFFFFFFF, ($l1 + 4294967292) & 0xFFFFFFFF, $l0, $l1, 1106224);
$t19 = $l3 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ((unpack('V', $__hbM, $t19)[1]) !== 4);
if ($t20) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t21 = $l3 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = (unpack('V', $__hbM, $t21)[1]); if ($t22 + 4 > $__hbN) __oob($t22);
$l8 = (unpack('V', $__hbM, $t22)[1]) ^ 1376283091369227076;
break 2;
} while (false);
$t23 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t23 + 1 > $__hbN) __oob($t23);
$t24 = (($l0 + ($l1 >> (1 & 31))) & 0xFFFFFFFF); if ($t24 + 1 > $__hbN) __oob($t24);
$l8 = (((ord($__hbM[$t23])) << (8 & 63)) | (ord($__hbM[$t24]))) ^ 1376283091369227076;
$t25 = $l0; if ($t25 + 1 > $__hbN) __oob($t25);
$l7 = (ord($__hbM[$t25])) ^ 2611923443488327891;
} while (false);
$t26 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$l8 = ((__mul64(($l7 & 4294967295), (__shru64($l8, 32)))) ^ $l1) ^ (__rotl64((__mul64((__shru64($l7, 32)), ($l8 & 4294967295))), 32));
$t27 = $l2; $t28 = ((__mul32((((__mul32((((unpack('V', $__hbM, $t26)[1]) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2480367069)) + (((__shru64($l8, 32)) & 0xFFFFFFFF))) & 0xFFFFFFFF), 264118473)) + 1133410083) & 0xFFFFFFFF; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2958(0, 8, $l5, 1106192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(8, 16, $l5, 1106208);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2990(1106332, 43, ($l3 + 31) & 0xFFFFFFFF, 1106316, 1106272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2990(1106332, 43, ($l3 + 31) & 0xFFFFFFFF, 1106316, 1106240);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2666($l0) {
f2828($l0, 4, 8);
}

function f2667($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f2536(($l3 + 8) & 0xFFFFFFFF, $l2, 1, 1);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 8; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l5; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
__copy($__hbM, $l5, $l1, $l2);
} while (false);
$t10 = $l0 + 8; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2668($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = f2872($l0);
$t1 = $l2 + 12; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
f2665(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], ($l2 + 12) & 0xFFFFFFFF);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l1 ^ (__rotl32($l1, 15)));
}

function f2669($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t2)[1]); if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f2670(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t3)[1]) - (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF);
return $t4;
}

function f2670($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l2 + 8; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = f2627($l2, ($l2 + 8) & 0xFFFFFFFF);
$l0 = $t6;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2671($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = f586($l0, $l1, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
return $t2;
}

function f2672($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]); if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (unpack('V', $__hbM, $t3)[1]); if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (((((unpack('V', $__hbM, $t4)[1]) - (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t5 + 4 > $__hbN) __oob($t5);
return (int)(((unpack('V', $__hbM, $t2)[1]) === (unpack('V', $__hbM, $t5)[1])));
}

function f2673($l0) {
$t0 = f2674($l0, 63);
return $t0 ^ 1;
}

function f2674($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2758(($l2 + 8) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = (unpack('V', $__hbM, $t0)[1]) & ((int)(((unpack('V', $__hbM, $t1)[1]) === $l1)));
$t2 = ($l1 !== 1);
if ($t2) { break 1; }
f2687($l0);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}

function f2675($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 4; }
} while (false);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t2)[1]) + 25; if ($t3 + 1 > $__hbN) __oob($t3);
$l1 = ord($__hbM[$t3]);
break 3;
} while (false);
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (unpack('V', $__hbM, $t4)[1]) + 25; if ($t5 + 1 > $__hbN) __oob($t5);
$l1 = ord($__hbM[$t5]);
break 2;
} while (false);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = (unpack('V', $__hbM, $t6)[1]) + 24; if ($t7 + 1 > $__hbN) __oob($t7);
$l1 = ord($__hbM[$t7]);
} while (false);
return $l1 & 1;
}

function f2676($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 12; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = f2637(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$l4 = $t3;
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}

function f2677($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = f2669(($l2 + 8) & 0xFFFFFFFF, $l1);
$l0 = $t3;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2678($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 12; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = f2643(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$l4 = $t3;
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}

function f2679($l0) {
global $__hbM, $__hbN;
do {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = ((($l0 > 261631)) ? 1064353 : ((($l0 >> (9 & 31)) + 1118464) & 0xFFFFFFFF)); if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = (((((ord($__hbM[$t1])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1121088; if ($t2 + 1 > $__hbN) __oob($t2);
$l0 = (ord($__hbM[$t2])) >> (($l0 & 7) & 31);
break 2;
} while (false);
$t3 = $l0 + 1118976; if ($t3 + 1 > $__hbN) __oob($t3);
$l0 = ord($__hbM[$t3]);
} while (false);
return $l0 & 1;
}

function f2680($l0) {
global $__hbM, $__hbN;
do {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = ((($l0 > 918015)) ? 1064353 : ((($l0 >> (9 & 31)) + 1119104) & 0xFFFFFFFF)); if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = (((((ord($__hbM[$t1])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1121088; if ($t2 + 1 > $__hbN) __oob($t2);
$l0 = (ord($__hbM[$t2])) >> (($l0 & 7) & 31);
break 2;
} while (false);
$t3 = $l0 + 1120960; if ($t3 + 1 > $__hbN) __oob($t3);
$l0 = ord($__hbM[$t3]);
} while (false);
return $l0 & 1;
}

function f2681($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f292($l0, $l3, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l3 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = ((unpack('V', $__hbM, $t8)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l0 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l1; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2682($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$l4 = 0;
$l5 = 0;
do {
do {
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
f2683(($l2 + 8) & 0xFFFFFFFF, $l6, unpack('V', $__hbM, $t4)[1], 1, 0);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
do {
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l6 !== 4294967295);
if ($t7) { break 1; }
$t8 = $l0 + 16; $t9 = 0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
break 3;
} while (false);
$t12 = $l2 + 32; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l2 + 60; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 24; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l2 + 52; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 44; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l2 + 64; $t22 = $l4; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2 + 40; $t24 = $l5; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 36; $t26 = $l6; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
f2684(($l2 + 8) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF);
do {
$t27 = $l2 + 8; if ($t27 + 1 > $__hbN) __oob($t27);
$t28 = ((ord($__hbM[$t27])) !== 1);
if ($t28) { break 1; }
$t29 = $l2 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
$l1 = unpack('V', $__hbM, $t29)[1];
$t30 = $l0 + 16; $t31 = 0; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = $l1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
break 3;
} while (false);
$t34 = $l2 + 10; if ($t34 + 1 > $__hbN) __oob($t34);
$l4 = ord($__hbM[$t34]);
$t35 = $l2 + 9; if ($t35 + 1 > $__hbN) __oob($t35);
$l5 = ord($__hbM[$t35]);
} while (false);
$t36 = $l1 + 4; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l1 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$l6 = unpack('V', $__hbM, $t37)[1];
$t38 = ($l6) ? (unpack('V', $__hbM, $t36)[1]) : 1106375;
$t39 = ($l6) ? $l6 : 4;
$l6 = $l5 & 1;
f2683(($l2 + 8) & 0xFFFFFFFF, $t38, $t39, $l6, 0);
$t40 = $l2 + 12; if ($t40 + 4 > $__hbN) __oob($t40);
$l5 = unpack('V', $__hbM, $t40)[1];
do {
$t41 = $l2 + 8; if ($t41 + 4 > $__hbN) __oob($t41);
$l7 = unpack('V', $__hbM, $t41)[1];
$t42 = ($l7 !== 4294967295);
if ($t42) { break 1; }
$t43 = $l0 + 16; $t44 = 0; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0; $t46 = $l5; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
break 2;
} while (false);
$t47 = $l2 + 32; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = $l2 + 60; $t49 = unpack('V', $__hbM, $t47)[1]; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 24; if ($t50 + 8 > $__hbN) __oob($t50);
$t51 = $l2 + 52; $t52 = unpack('P', $__hbM, $t50)[1]; if ($t51 + 8 > $__hbN) __oob($t51);
__st64($__hbM, $t51, $t52);
$t53 = $l2 + 16; if ($t53 + 8 > $__hbN) __oob($t53);
$t54 = $l2 + 44; $t55 = unpack('P', $__hbM, $t53)[1]; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l2 + 40; $t57 = $l5; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 36; $t59 = $l7; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 92; $t61 = $l3; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 86; $t63 = 0; if ($t62 + 1 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255);
$t64 = $l2 + 80; $t65 = 0; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = 0 + 1106072; if ($t66 + 8 > $__hbN) __oob($t66);
$t67 = $l2 + 64; $t68 = unpack('P', $__hbM, $t66)[1]; if ($t67 + 8 > $__hbN) __oob($t67);
__st64($__hbM, $t67, $t68);
$t69 = 0 + 1106080; if ($t69 + 8 > $__hbN) __oob($t69);
$t70 = $l2 + 72; $t71 = unpack('P', $__hbM, $t69)[1]; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
$t72 = $l2 + 85; $t73 = $l4 & 1; if ($t72 + 1 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255);
$t74 = $l2 + 84; $t75 = $l6; if ($t74 + 1 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255);
$t76 = $l1; if ($t76 + 4 > $__hbN) __oob($t76);
$t77 = $l2 + 88; $t78 = unpack('V', $__hbM, $t76)[1]; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
f2685($l0, ($l2 + 36) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
}

