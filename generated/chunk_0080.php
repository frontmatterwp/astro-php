<?php
namespace AstroValidation;
function f2819($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
do {
$l1 = ($l0 + 4294967287) & 0xFFFFFFFF;
$t0 = ($l1 > 23);
if ($t0) { break 1; }
$l2 = 1;
$t1 = (8388639 >> ($l1 & 31)) & 1;
if ($t1) { break 2; }
} while (false);
$l2 = 0;
$t2 = ($l0 < 133);
if ($t2) { break 1; }
do {
do {
$l1 = $l0 >> (8 & 31);
$t3 = ($l1 === 0);
if ($t3) { break 1; }
do {
$t4 = ($l1 === 48);
if ($t4) { break 1; }
$t5 = ($l1 === 32);
if ($t5) { break 3; }
$t6 = ($l1 !== 22);
if ($t6) { break 4; }
$l2 = (int)(($l0 === 5760));
break 4;
} while (false);
$l2 = (int)(($l0 === 12288));
break 3;
} while (false);
$t7 = ($l0 & 255) + 1141769; if ($t7 + 1 > $__hbN) __oob($t7);
$l2 = ord($__hbM[$t7]);
break 2;
} while (false);
$t8 = ($l0 & 255) + 1141769; if ($t8 + 1 > $__hbN) __oob($t8);
$l2 = ((ord($__hbM[$t8])) & 2) >> (1 & 31);
} while (false);
return $l2 & 1;
}

function f2820($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l1 + 8) & 0xFFFFFFFF;
do {
while (true) {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
f2821(($l2 + 8) & 0xFFFFFFFF, $l3);
do {
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 1);
if ($t3) { break 1; }
$l1 = 0;
break 3;
} while (false);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f2819(unpack('V', $__hbM, $t4)[1]);
$t6 = $t5;
if ($t6) { continue 1; }
break;
}
$t7 = $l1 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l6 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = ((($l3 - $l6) & 0xFFFFFFFF) + (unpack('V', $__hbM, $t9)[1])) & 0xFFFFFFFF;
$t10 = $l0 + 4; $t11 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; $t13 = ((((($l5 + $l6) & 0xFFFFFFFF) - (($l4 + $l3) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$l1 = 1;
} while (false);
$t14 = $l0; $t15 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2821($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ((unpack('V', $__hbM, $t0)[1]) !== $l2);
if ($t2) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l3 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t3 = $l1 + 4; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
$t5 = $l3; if ($t5 + 1 > $__hbN) __oob($t5);
$l3 = __s8_32(ord($__hbM[$t5]));
$t6 = (__s32($l3) > __s32(4294967295));
if ($t6) { break 1; }
$l4 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t7 = $l1 + 4; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
$t9 = $l4; if ($t9 + 1 > $__hbN) __oob($t9);
$l4 = ord($__hbM[$t9]);
$l5 = __s8_32($l4 & 255);
$t10 = (__s32($l5) < __s32(4294967232));
if ($t10) { break 1; }
$l1 = $l4 & 31;
break 2;
} while (false);
$l4 = ($l2 + 4294967293) & 0xFFFFFFFF;
$t11 = $l1 + 4; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
do {
do {
$t13 = $l4; if ($t13 + 1 > $__hbN) __oob($t13);
$l4 = ord($__hbM[$t13]);
$l6 = __s8_32($l4 & 255);
$t14 = (__s32($l6) < __s32(4294967232));
if ($t14) { break 1; }
$l1 = $l4 & 15;
break 2;
} while (false);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$t15 = $l1 + 4; $t16 = $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2; if ($t17 + 1 > $__hbN) __oob($t17);
$l1 = ((((ord($__hbM[$t17])) & 7) << (6 & 31)) & 0xFFFFFFFF) | ($l6 & 63);
} while (false);
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ($l5 & 63);
} while (false);
$l3 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ($l3 & 63);
} while (false);
$l1 = 1;
} while (false);
$t18 = $l0 + 4; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
}

function f2822($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f1769($l0);
} while (false);
}

function f2823($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
f2824(($l1 + 4) & 0xFFFFFFFF, unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
f2822($l0);
$t4 = $l1 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 8; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 4; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l0; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l0; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) !== 4294967295);
if ($t11) { break 1; }
f2953(1129228, 40, 1129268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2824($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f2802(($l3 + 8) & 0xFFFFFFFF, $l2, 1, 1);
$t0 = $l3 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = ($l2 === 0);
if ($t3) { break 1; }
__copy($__hbM, $l4, $l1, $l2);
} while (false);
$t4 = $l0 + 8; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2825($l0, $l1, $l2, $l3) {
$t0 = f2838($l0, $l1, $l2, $l3);
return $t0;
}

function f2826($l0, $l1, $l2, $l3) {
$l4 = 0;
$l4 = 0;
do {
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$t1 = f3023($l2, ($l0 + (($l1 - $l3) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
$l4 = (int)(($t1 === 0));
} while (false);
return $l4;
}

function f2827($l0) {
f2828($l0, 1, 1);
}

function f2828($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$l4 = 0;
$l5 = ($l3 + 12) & 0xFFFFFFFF;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = $l3 + 12; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l4 = __mul32($l6, $l2);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
$l5 = ($l3 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
} while (false);
$t6 = $l5; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = $l3 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l4 === 0);
if ($t9) { break 1; }
$t10 = $l3 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l5 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l5 === 0);
if ($t11) { break 1; }
f139($l2, $l5, $l4);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2829($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) !== 1);
if ($t2) { break 1; }
$t3 = $l2 + 12; $t4 = ($l0 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = f2976($l1, 1129304, 4, ($l2 + 12) & 0xFFFFFFFF, 1129284);
$l0 = $t5;
break 2;
} while (false);
$t6 = f2980($l1, 1129300, 4);
$l0 = $t6;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2830($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 1 > $__hbN) __oob($t1);
$l0 = ord($__hbM[$t1]);
$t2 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1129376; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 1129368; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = f2980($l1, unpack('V', $__hbM, $t2)[1], ord($__hbM[$t3]));
return $t4;
}

function f2831($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 & 33554432;
if ($t2) { break 1; }
do {
$t3 = $l2 & 67108864;
if ($t3) { break 1; }
$t4 = f3007($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = f3009($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = f3015($l0, $l1);
return $t6;
}

function f2832($l0, $l1, $l2) {
f142();
do {
$t0 = $l2;
if ($t0) { break 1; }
$t1 = f138($l1, $l0);
$s0 = $t1;
return $s0;
} while (false);
$t2 = f141($l1, $l0);
return $t2;
}

function f2833($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
do {
do {
do {
do {
$l5 = __mul64($l4, $l1);
$t0 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l4 = ($l5 & 0xFFFFFFFF);
$t1 = ($l4 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l4;
if ($t2) { break 2; }
$t3 = $l0 + 8; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = 0;
$t5 = $l0 + 4; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 4;
} while (false);
$t7 = $l0 + 4; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
do {
$t9 = f2832($l3, $l4, $l2);
$l2 = $t9;
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 8; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l3 = 0;
break 3;
} while (false);
$t15 = $l0 + 8; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l3 = 1;
} while (false);
$t19 = $l0; $t20 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
}

function f2834($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
while (true) {
do {
$t0 = $l2;
if ($t0) { break 1; }
return;
} while (false);
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f2835($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f2836(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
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

function f2836($l0, $l1, $l2, $l3, $l4, $l5) {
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
f2839(($l6 + 4) & 0xFFFFFFFF, $l1, $l7, $l4, $l5);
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

function f2837($l0, $l1, $l2) {
$t0 = f3023($l0, $l1, $l2);
return (int)(($t0 === 0));
}

function f2838($l0, $l1, $l2, $l3) {
$l4 = 0;
$l4 = 0;
do {
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$t1 = f2837($l2, $l0, $l3);
$l4 = $t1;
} while (false);
return $l4;
}

function f2839($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 1;
$l7 = 4;
do {
do {
$l10 = __mul64($l4, $l2);
$t0 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l2 = ($l10 & 0xFFFFFFFF);
$t1 = ($l2 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l7 = 0;
$l8 = ($l5 + 28) & 0xFFFFFFFF;
do {
do {
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$l9 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l9 === 0);
if ($t4) { break 1; }
$t5 = $l5 + 28; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = __mul32($l9, $l4);
$t7 = $l1 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$l8 = ($l5 + 24) & 0xFFFFFFFF;
break 2;
} while (false);
} while (false);
$t8 = $l8; $t9 = $l7; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
do {
do {
$t10 = $l5 + 28; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) === 0);
if ($t11) { break 1; }
do {
$t12 = $l5 + 24; if ($t12 + 4 > $__hbN) __oob($t12);
$l7 = unpack('V', $__hbM, $t12)[1];
$t13 = $l7;
if ($t13) { break 1; }
f2648(($l5 + 16) & 0xFFFFFFFF, $l3, $l2);
$t14 = $l5 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
$l1 = unpack('V', $__hbM, $t14)[1];
$t15 = $l5 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$l4 = unpack('V', $__hbM, $t15)[1];
break 3;
} while (false);
$t16 = f140($l4, $l7, $l3, $l2);
$l4 = $t16;
$l1 = $l2;
break 2;
} while (false);
f2648(($l5 + 8) & 0xFFFFFFFF, $l3, $l2);
$t17 = $l5 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$l1 = unpack('V', $__hbM, $t17)[1];
$t18 = $l5 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l4 = unpack('V', $__hbM, $t18)[1];
} while (false);
do {
$t19 = $l4;
if ($t19) { break 1; }
$t20 = $l0 + 4; $t21 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$l7 = 8;
break 3;
} while (false);
$t22 = $l0 + 4; $t23 = $l4; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$l6 = 0;
$l7 = 8;
$l2 = $l1;
break 2;
} while (false);
$l2 = 0;
} while (false);
$t24 = (($l0 + $l7) & 0xFFFFFFFF); $t25 = $l2; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l6; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f2840($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2835($l0, $l2, $l1, 1, 1);
} while (false);
}

function f2841($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
f2842(($l4 + 4) & 0xFFFFFFFF, $l1, 0, $l2, $l3);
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

function f2842($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
do {
$l6 = __mul64($l4, $l1);
$t0 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l4 = ($l6 & 0xFFFFFFFF);
$t1 = ($l4 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l4;
if ($t2) { break 2; }
$t3 = $l0 + 8; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = 0;
$t5 = $l0 + 4; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 4;
} while (false);
$t7 = $l0 + 4; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
f198(($l5 + 8) & 0xFFFFFFFF, $l3, $l4, $l2);
do {
$t9 = $l5 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 8; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l3 = 0;
break 3;
} while (false);
$t15 = $l0 + 8; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l3 = 1;
} while (false);
$t19 = $l0; $t20 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f2843($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = $l1 & 255;
if ($t0) { break 1; }
f2842(($l3 + 20) & 0xFFFFFFFF, $l2, 1, 1, 1);
$t1 = $l3 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 2; }
$t4 = $l3 + 28; if ($t4 + 4 > $__hbN) __oob($t4);
f2937($l1, unpack('V', $__hbM, $t4)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2841(($l3 + 8) & 0xFFFFFFFF, $l2, 1, 1);
$t5 = $l3 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l3 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l0 + 4; $t8 = $l5; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
$t11 = ($l2 === 0);
if ($t11) { break 1; }
__fill($__hbM, $l5, $l1, $l2);
} while (false);
$t12 = $l0 + 8; $t13 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = $l3 + 28; if ($t14 + 4 > $__hbN) __oob($t14);
$l4 = unpack('V', $__hbM, $t14)[1];
$t15 = $l0 + 8; $t16 = $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f2844($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f2845(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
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

function f2845($l0, $l1, $l2, $l3, $l4, $l5) {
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
f2848(($l6 + 4) & 0xFFFFFFFF, $l1, $l7, $l4, $l5);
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

function f2846($l0, $l1, $l2) {
f2849($l0, $l1, ($l2 - $l1) & 0xFFFFFFFF);
}

function f2847($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2844($l0, $l2, $l1, 1, 1);
} while (false);
}

function f2848($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 1;
$l7 = 4;
do {
do {
$l8 = __mul64($l4, $l2);
$t0 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l2 = ($l8 & 0xFFFFFFFF);
$t1 = ($l2 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
f204(($l5 + 20) & 0xFFFFFFFF, $l1, $l3, $l4);
do {
do {
$t2 = $l5 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 1; }
do {
$t4 = $l5 + 28; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4;
if ($t5) { break 1; }
f198(($l5 + 8) & 0xFFFFFFFF, $l3, $l2, 0);
$t6 = $l5 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
break 3;
} while (false);
$t8 = $l5 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f140(unpack('V', $__hbM, $t8)[1], $l4, $l3, $l2);
$l4 = $t9;
$l1 = $l2;
break 2;
} while (false);
f198($l5, $l3, $l2, 0);
$t10 = $l5 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
} while (false);
do {
$t12 = $l4;
if ($t12) { break 1; }
$t13 = $l0 + 4; $t14 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l7 = 8;
break 3;
} while (false);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$l6 = 0;
$l7 = 8;
$l2 = $l1;
break 2;
} while (false);
$l2 = 0;
} while (false);
$t17 = (($l0 + $l7) & 0xFFFFFFFF); $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l6; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f2849($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
f2847($l0, $l2);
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

function f2850() {
f2957(1129400, 73, 1129436);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2851($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 !== $l4);
if ($t2) { break 1; }
$l4 = (($l1 > 8)) ? $l1 : 8;
f2852(($l2 + 8) & 0xFFFFFFFF, ($l4 ^ 4294967295) >> (31 & 31), $l4, 1129512);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
do {
do {
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = $l0 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
$t6 = $l7 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l3 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l6 > $l1);
if ($t8) { break 1; }
$l1 = (($l1 - $l6) & 0xFFFFFFFF) & ((0 - $l5) & 0xFFFFFFFF);
$t9 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l1 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l3 + 16; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l7, $l5, $l6);
$l1 = $t13;
$t14 = ($l1 === 0);
if ($t14) { break 4; }
} while (false);
$t15 = $l0 + 4; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
$l1 = (($l1 > $l3)) ? $l1 : $l3;
$l5 = (($l1 > 8)) ? $l1 : 8;
$l1 = ($l5 + $l3) & 0xFFFFFFFF;
$t19 = ($l1 < $l5);
if ($t19) { break 3; }
f2852(($l2 + 16) & 0xFFFFFFFF, ($l1 ^ 4294967295) >> (31 & 31), $l1, 1129544);
$t20 = $l0 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$l7 = unpack('V', $__hbM, $t20)[1];
$t21 = $l2 + 20; if ($t21 + 4 > $__hbN) __oob($t21);
$l5 = unpack('V', $__hbM, $t21)[1];
$t22 = $l2 + 16; if ($t22 + 4 > $__hbN) __oob($t22);
$l6 = unpack('V', $__hbM, $t22)[1];
$t23 = $l0 + 12; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l2 + 28; $t25 = unpack('V', $__hbM, $t23)[1]; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = f2854(($l2 + 28) & 0xFFFFFFFF, $l4, 1, $l3, $l6, $l5);
$l3 = $t26;
$t27 = ($l3 === 0);
if ($t27) { break 4; }
$t28 = $l0; $t29 = $l3; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = ($l3 + (($l7 - $l4) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$l1 = ($l3 + $l1) & 0xFFFFFFFF;
} while (false);
$t32 = $l0 + 8; $t33 = $l1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2989(1129452, 57, 1129528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2941($l6, $l5);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2852($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
$t0 = $l1;
if ($t0) { break 1; }
f2990(1129452, 57, ($l4 + 15) & 0xFFFFFFFF, 1129592, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f2853($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 8; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 4; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 1; }
$t6 = $l0 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$l4 = 0;
break 2;
} while (false);
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l0 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
$l4 = (int)(($l5 >= $l6));
$l5 = ($l5 - $l6) & 0xFFFFFFFF;
} while (false);
$t10 = $l3 + 16; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 12; $t13 = $l4; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 20; $t15 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l4 = unpack('V', $__hbM, $t16)[1];
$l1 = (($l2 > 16336)) ? $l2 : 16336;
$t17 = $l3 + 24; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$l7 = 0;
do {
$l4 = ($l4 + 4294967272) & 0xFFFFFFFF;
$t19 = (__s32($l4) < __s32(0));
if ($t19) { break 1; }
$l4 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$t20 = $l3 + 28; $t21 = (($l4 > $l1)) ? $l4 : $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l3 + 32; $t23 = $l0; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 56; $t25 = ($l3 + 20) & 0xFFFFFFFF; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 52; $t27 = ($l3 + 4) & 0xFFFFFFFF; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 48; $t29 = ($l3 + 12) & 0xFFFFFFFF; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 44; $t31 = ($l3 + 24) & 0xFFFFFFFF; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 40; $t33 = ($l3 + 28) & 0xFFFFFFFF; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 36; $t35 = ($l3 + 4) & 0xFFFFFFFF; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l3 + 60; $t37 = ($l3 + 48) & 0xFFFFFFFF; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$l5 = ($l3 + 68) & 0xFFFFFFFF;
while (true) {
do {
do {
do {
$t38 = $l0; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = unpack('V', $__hbM, $t38)[1];
if ($t39) { break 1; }
$t40 = $l3 + 28; if ($t40 + 4 > $__hbN) __oob($t40);
$l1 = unpack('V', $__hbM, $t40)[1];
break 2;
} while (false);
$t41 = $l3 + 28; if ($t41 + 4 > $__hbN) __oob($t41);
$l1 = unpack('V', $__hbM, $t41)[1];
$t42 = $l3 + 8; if ($t42 + 4 > $__hbN) __oob($t42);
$l4 = unpack('V', $__hbM, $t42)[1];
$t43 = $l0 + 4; if ($t43 + 4 > $__hbN) __oob($t43);
$l6 = unpack('V', $__hbM, $t43)[1];
$t44 = ($l4 >= $l6);
if ($t44) { break 1; }
$t45 = ($l6 > 16335);
if ($t45) { break 1; }
$t46 = ($l1 < $l4);
if ($t46) { break 1; }
$t47 = $l0 + 8; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = (unpack('V', $__hbM, $t47)[1]) + 20; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = ((unpack('V', $__hbM, $t48)[1]) === 0);
if ($t49) { break 2; }
} while (false);
$t50 = $l3 + 24; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = ($l1 < (unpack('V', $__hbM, $t50)[1]));
if ($t51) { break 3; }
$t52 = $l3 + 8; if ($t52 + 4 > $__hbN) __oob($t52);
$l4 = unpack('V', $__hbM, $t52)[1];
} while (false);
$t53 = $l3 + 28; $t54 = $l1 >> (1 & 31); if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 4; if ($t55 + 4 > $__hbN) __oob($t55);
f2859(($l3 + 64) & 0xFFFFFFFF, $l1, unpack('V', $__hbM, $t55)[1], $l4);
$t56 = $l3 + 64; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = ((unpack('V', $__hbM, $t56)[1]) !== 1);
if ($t57) { break 2; }
$t58 = f2860(($l3 + 60) & 0xFFFFFFFF, $l5);
$l1 = $t58;
$t59 = ($l1 === 0);
if ($t59) { continue 1; }
break;
}
$t60 = $l0 + 8; $t61 = $l1; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 16; if ($t62 + 4 > $__hbN) __oob($t62);
$t63 = $l3 + 4; if ($t63 + 4 > $__hbN) __oob($t63);
$l7 = (((unpack('V', $__hbM, $t62)[1]) - $l2) & 0xFFFFFFFF) & ((0 - (unpack('V', $__hbM, $t63)[1])) & 0xFFFFFFFF);
$t64 = $l1 + 16; $t65 = $l7; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 80) & 0xFFFFFFFF;
return $l7;
}

function f2854($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = $l7 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = unpack('V', $__hbM, $t2)[1];
do {
do {
do {
$t3 = ($l2 < $l4);
if ($t3) { break 1; }
$t4 = ($l8 !== $l1);
if ($t4) { break 1; }
$l0 = 0;
$t5 = $l2 & (($l2 + 4294967295) & 0xFFFFFFFF);
if ($t5) { break 3; }
$l9 = ($l5 - $l3) & 0xFFFFFFFF;
$t6 = ($l9 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t6) { break 3; }
$t7 = ($l9 > $l1);
if ($t7) { break 1; }
$l0 = (($l8 - $l9) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t8 = $l7; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ($l0 < (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l7 + 16; $t11 = $l0; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = ($l3 === 0);
if ($t12) { break 3; }
break 2;
} while (false);
do {
do {
$t13 = ($l5 > $l8);
if ($t13) { break 1; }
$l0 = (($l8 - $l5) & 0xFFFFFFFF) & ((0 - $l4) & 0xFFFFFFFF);
$t14 = $l7; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l0 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l7 + 16; $t17 = $l0; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = f2853($l6, $l4, $l5);
$l0 = $t18;
$t19 = $l0;
if ($t19) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t20 = ($l3 === 0);
if ($t20) { break 2; }
} while (false);
__copy($__hbM, $l0, $l1, $l3);
} while (false);
return $l0;
}

function f2855() {
f2957(1129608, 27, 1129624);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2856($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 !== $l3);
if ($t2) { break 1; }
do {
do {
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l4 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l2 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l3 < 8);
if ($t6) { break 1; }
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$t7 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ($l3 < (unpack('V', $__hbM, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l2 + 16; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l4, 1, 8);
$l3 = $t11;
$t12 = ($l3 === 0);
if ($t12) { break 4; }
} while (false);
$t13 = $l0 + 4; $t14 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ($l2 - $l3) & 0xFFFFFFFF;
$l5 = (($l2 > 8)) ? $l2 : 8;
$l4 = ($l5 + $l2) & 0xFFFFFFFF;
$t17 = ($l4 < $l5);
if ($t17) { break 3; }
f2852($l1, ($l4 ^ 4294967295) >> (31 & 31), $l4, 1129576);
$t18 = $l0 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$l6 = unpack('V', $__hbM, $t18)[1];
$t19 = $l1 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
$t20 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$l7 = unpack('V', $__hbM, $t20)[1];
$t21 = $l0 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l1 + 12; $t23 = unpack('V', $__hbM, $t21)[1]; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = f2854(($l1 + 12) & 0xFFFFFFFF, $l3, 1, $l2, $l7, $l5);
$l2 = $t24;
$t25 = ($l2 === 0);
if ($t25) { break 4; }
$t26 = $l0; $t27 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 4; $t29 = ($l2 + (($l6 - $l3) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$l3 = ($l2 + $l4) & 0xFFFFFFFF;
} while (false);
$t30 = $l0 + 8; $t31 = $l3; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2989(1129452, 57, 1129560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2941($l7, $l5);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2857($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2858($l2, $l1);
do {
$t0 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 4; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2858($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$t1 = $l0 + 12; $t2 = 1163312; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
break 2;
} while (false);
$l3 = 1;
$t3 = (__s32($l1) <= __s32(4294967295));
if ($t3) { break 2; }
f2859($l2, $l1, 1, $l1);
$t4 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) === 0);
if ($t5) { break 2; }
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 24; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 4; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l2 + 16; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = f2861(($l2 + 16) & 0xFFFFFFFF, 1163312);
$l1 = $t12;
$t13 = ($l1 === 0);
if ($t13) { break 2; }
$t14 = $l0 + 12; $t15 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$l3 = 0;
$t16 = $l0 + 4; $t17 = 0; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
$t18 = $l0; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2859($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
do {
$l2 = (($l2 > 16)) ? $l2 : 16;
$l4 = ((($l3 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t0 = ($l4 < $l3);
if ($t0) { break 1; }
$l3 = 0;
do {
do {
do {
$l4 = $l4 & ((0 - $l2) & 0xFFFFFFFF);
$l1 = (($l1 > $l4)) ? $l1 : $l4;
$t1 = ($l1 < 4096);
if ($t1) { break 1; }
$l4 = ($l1 + 4143) & 0xFFFFFFFF;
$t2 = ($l4 < (($l1 + 48) & 0xFFFFFFFF));
if ($t2) { break 3; }
$l3 = $l4 & 4294963200;
break 2;
} while (false);
$l3 = (1 << (((32 - (__clz32((($l1 + 47) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
} while (false);
$l1 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967248) & 0xFFFFFFFF;
$t3 = ($l1 < $l3);
if ($t3) { break 2; }
$t4 = $l0 + 12; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = 1;
} while (false);
$t10 = $l0; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
return;
} while (false);
f2862();
throw new \RuntimeException('wasm trap: unreachable');
}

function f2860($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 1; }
$l0 = 0;
$t4 = $l3 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t4)[1]) < (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 2; }
} while (false);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = (unpack('V', $__hbM, $t7)[1]); if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f2861($l1, unpack('V', $__hbM, $t8)[1]);
$l0 = $t9;
} while (false);
return $l0;
}

function f2861($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ((__popcnt($l3)) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l4 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t3) { break 1; }
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
f142();
$t5 = f138($l4, $l3);
$l5 = $t5;
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$l2 = ($l5 + $l0) & 0xFFFFFFFF;
$t7 = $l2 + 12; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 8; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 4; $t12 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 20; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l2 + 20; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l0) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 16; $t19 = $l2; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
return $l2;
}

function f2862() {
f2850();
throw new \RuntimeException('wasm trap: unreachable');
}

function f2863($l0) {
f2857($l0, 0);
}

function f2864($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
while (true) {
$t0 = ($l0 === 1163312);
if ($t0) { break 2; }
$t1 = $l0 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
f139(unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1]);
$l0 = $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2865($l0) {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
f2866();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1129640, 57, 1129668);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2866() {
f2957(1129684, 35, 1129704);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2867($l0) {
f2863($l0);
}

function f2868($l0) {
global $__hbM, $__hbN;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
f2864(unpack('V', $__hbM, $t0)[1]);
}

function f2869($l0, $l1) {
$t0 = f2980($l1, 1129720, 11);
return $t0;
}

function f2870($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 4; $t5 = ((unpack('V', $__hbM, $t3)[1]) + 9) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f2871($l0, $l1, $l2, $l3) {
do {
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$s0 = 2147483648 >> ((__clz32((__divu((($l0 - $l3) & 0xFFFFFFFF), $l1)))) & 31);
return $s0;
} while (false);
f2995(1129732);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2872($l0) {
return 0;
}

function f2873($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
do {
$t3 = (($l1 + 4) & 0xFFFFFFFF); if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) !== $l0);
if ($t4) { break 1; }
$t5 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f3023(unpack('V', $__hbM, $t5)[1], $l3, $l0);
$t7 = ($t6 === 0);
if ($t7) { break 3; }
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return (int)(($l2 !== 0));
}

function f2874($l0, $l1, $l2) {
f2875($l0, $l1, ($l1 + $l2) & 0xFFFFFFFF);
}

function f2875($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l3 = ($l2 - $l1) & 0xFFFFFFFF;
f2880($l0, $l3);
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = ($l2 === $l1);
if ($t1) { break 1; }
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
__copy($__hbM, ((unpack('V', $__hbM, $t3)[1]) + $l4) & 0xFFFFFFFF, $l1, $l3);
} while (false);
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
} while (false);
$t5 = $l0 + 8; $t6 = ($l4 + $l3) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
}

function f2876($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = (($l0 & 255) !== 117);
if ($t0) { break 1; }
$t1 = $l3 + 10; $t2 = 808482140; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = ($l1 & 15) + 1130260; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = $l3 + 15; $t5 = ord($__hbM[$t3]); if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = (((($l1 & 240) >> (4 & 31)) + 1130260) & 0xFFFFFFFF); if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = $l3 + 14; $t8 = ord($__hbM[$t6]); if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
f2875($l2, ($l3 + 10) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t9 = $l3 + 9; $t10 = $l0; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l3 + 8; $t12 = 92; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
f2875($l2, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 10) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2877($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l2; if ($t0 + 8 > $__hbN) __oob($t0);
f3028($l4, unpack('P', $__hbM, $t0)[1], 0, $l1, 0);
$t1 = $l2 + 8; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = $l4 + 8; if ($t2 + 8 > $__hbN) __oob($t2);
$l1 = __add64((__mul64($l1, (unpack('P', $__hbM, $t1)[1]))), (unpack('P', $__hbM, $t2)[1]));
$l5 = ((0 - $l3) & 0xFFFFFFFF);
$t3 = $l0; $t4 = (__shru64($l1, $l5)) & 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
$t5 = $l4; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0 + 1; $t7 = (int)(((($l1 << ($l3 & 63)) | (__shru64((unpack('P', $__hbM, $t5)[1]), $l5))) === 0)); if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

