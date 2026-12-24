<?php
namespace AstroValidation;
function f800($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$t3 = $l3; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) !== 45);
if ($t4) { break 1; }
$t5 = $l1 + 64; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = f514($l1);
$t8 = $l1 + 60; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 56; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
do {
do {
do {
$t10 = ($l4 >= $l5);
if ($t10) { break 1; }
$t11 = $l1 + 52; if ($t11 + 4 > $__hbN) __oob($t11);
$l6 = unpack('V', $__hbM, $t11)[1];
$l3 = 0;
do {
while (true) {
$l2 = ($l5 + $l3) & 0xFFFFFFFF;
$t12 = ($l2 === $l6);
if ($t12) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 + 1 > $__hbN) __oob($t13);
$l2 = ord($__hbM[$t13]);
$t14 = $l2 + 1084864; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = ((ord($__hbM[$t14])) === 0);
if ($t15) { continue 1; }
break;
}
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t16 = $l1 + 56; $t17 = $l6; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
break 5;
} while (false);
$l7 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
$t18 = ($l3 === 32);
if ($t18) { break 3; }
$l2 = ($l5 + $l3) & 0xFFFFFFFF;
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l6;
$t19 = $l2; if ($t19 + 1 > $__hbN) __oob($t19);
$l2 = ord($__hbM[$t19]);
$t20 = $l2 + 1084864; if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = ((ord($__hbM[$t20])) === 0);
if ($t21) { continue 1; }
break;
}
$l3 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t22 = $l1 + 56; $t23 = ($l5 + $l3) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = (__s32((__s8_32($l2 & 255))) > __s32(4294967295));
if ($t24) { break 3; }
f528($l1);
break 3;
} while (false);
$l5 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f763(($l0 + 16) & 0xFFFFFFFF, $l1, 4);
$l8 = 1;
} while (false);
$t25 = $l0 + 8; $t26 = 0; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l0; $t28 = $l8; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
}

function f801($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = ((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l4 & 255) === 99);
if ($t1) { break 1; }
f295(($l3 + 8) & 0xFFFFFFFF, $l4);
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l5 = unpack('P', $__hbM, $t4)[1];
$t5 = f802(unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF), $l1, $l2);
f267($l0, $t5);
} while (false);
f337($l0);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f802($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 4; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 12; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 8; $t7 = $l6; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l6 + 16) & 0xFFFFFFFF, 1062768, ($l6 + 8) & 0xFFFFFFFF);
$t8 = f2632(($l6 + 16) & 0xFFFFFFFF);
$l1 = $t8;
f391(($l6 + 16) & 0xFFFFFFFF, $l2, $l3, 1079279, 12);
f393(($l6 + 40) & 0xFFFFFFFF, $l4, $l5, 1079291, 23);
$t9 = f440($l1, ($l6 + 16) & 0xFFFFFFFF);
$l1 = $t9;
$__hbG0 = ($l6 + 64) & 0xFFFFFFFF;
return $l1;
}

function f803($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 132);
if ($t1) { break 1; }
f804($l1, $l0);
$t2 = $l1; if ($t2 + 8 > $__hbN) __oob($t2);
$l2 = unpack('P', $__hbM, $t2)[1];
$t3 = $l1 + 8; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0 + 296; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l0 + 288; $t7 = $l2; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f804($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 48; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 64; $t3 = (((unpack('V', $__hbM, $t0)[1]) ^ 4294967295) + (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f628($l1, 164, 165);
f763($l0, $l1, $t4);
}

function f805($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f806($l1, $l0);
$t0 = $l1; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$t1 = $l1 + 8; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = $l0 + 296; $t3 = unpack('P', $__hbM, $t1)[1]; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 288; $t5 = $l2; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f806($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 64; $t3 = ($l2 - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 60; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$l4 = $l2;
do {
while (true) {
do {
do {
do {
$t5 = ($l3 >= $l4);
if ($t5) { break 1; }
$t6 = $l1 + 52; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$l6 = 0;
do {
while (true) {
$l7 = ($l4 + $l6) & 0xFFFFFFFF;
$t7 = ($l7 === $l5);
if ($t7) { break 2; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t8 = $l7; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = (ord($__hbM[$t8])) + 1089152; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) === 0);
if ($t10) { continue 1; }
break;
}
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t11 = $l1 + 56; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 5;
} while (false);
$l8 = ($l4 + 32) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
$t13 = ($l6 === 32);
if ($t13) { break 3; }
$l7 = ($l4 + $l6) & 0xFFFFFFFF;
$l5 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l5;
$t14 = $l7; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = (ord($__hbM[$t14])) + 1089152; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t15])) === 0);
if ($t16) { continue 1; }
break;
}
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l6 = ($l4 + $l6) & 0xFFFFFFFF;
$t17 = $l1 + 56; $t18 = $l6; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = ($l6 !== $l2);
if ($t19) { break 3; }
$t20 = f514($l1);
break 3;
} while (false);
$l4 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f763($l0, $l1, 4);
}

function f807($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
$t0 = f334($l0, 134);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = f791($l0);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = $l0 + 548; if ($t4 + 4 > $__hbN) __oob($t4);
f2786(($l1 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t4)[1]);
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f808(unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
f267($l0, $t7);
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f808($l0, $l1) {
$t0 = f447(1077015, 79);
$t1 = f2633($t0, 1077094, 30);
$t2 = f2628($t1, $l0, $l1);
return $t2;
}

function f809($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f122(($l2 + 8) & 0xFFFFFFFF, $l1, 4, 4);
$t0 = $l2 + 8; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$t1 = $l0 + 8; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l3; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f810($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 20);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 20);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 16; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 12; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7 + 8; $t14 = $l4; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l7 + 4; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l7; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = 13; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
}

function f811($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l7 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l8 < 24);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l8 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 24);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 21; $t10 = $l4; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l8 + 20; $t12 = $l3; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l8 + 16; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 12; $t16 = $l6; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8 + 8; $t18 = $l5; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l8 + 4; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l8; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
return $l8;
}

function f812($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 52);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 52);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7 + 48; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l7 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l3 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l7 + 16; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l7 + 20; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4 + 8; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l7 + 28; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l5; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l7 + 36; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l5 + 8; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l7 + 44; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
return $l7;
}

function f813($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 < 44);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l6 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 44);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 40; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l6 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l3 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l6 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l6 + 24; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4 + 8; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l6 + 32; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
return $l6;
}

function f814($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l7 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l8 < 28);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l8 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 28);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 24; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l8 + 20; $t12 = $l6; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 16; $t14 = $l5; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l8 + 12; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8 + 8; $t18 = $l3; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l8 + 4; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l8; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
return $l8;
}

function f815($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 < 28);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l6 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 28);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 4; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 24; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l6 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l4 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l6 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 25; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f816($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 20);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 20);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 16; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 12; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7 + 8; $t14 = $l4; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l7 + 4; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l7; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = 6; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
}

function f817($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 20);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 20);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 16; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 12; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7 + 8; $t14 = $l4; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l7 + 4; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l7; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = 22; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
}

function f818($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__hbM, $__hbN;
$l11 = 0;
$l12 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l11 = unpack('V', $__hbM, $t0)[1];
$t1 = $l11 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l12 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l12 < 32);
if ($t2) { break 1; }
$l12 = (($l12 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t3 = $l11; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l12 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l11 + 16; $t6 = $l12; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 32);
$l12 = $t7;
$t8 = $l12;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l12 + 31; $t10 = $l10; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l12 + 30; $t12 = $l9; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l12 + 29; $t14 = $l8; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l12 + 28; $t16 = $l3; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l12 + 24; $t18 = 4294967295; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l12 + 20; $t20 = $l7; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l12 + 16; $t22 = $l6; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l12 + 12; $t24 = $l5; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l12 + 8; $t26 = $l4; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l12 + 4; $t28 = $l2; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l12; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
return $l12;
}

function f819($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l4 < 12);
if ($t2) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t3 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l4 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l3 + 16; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 12);
$l4 = $t7;
$t8 = $l4;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l4 + 8; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 4; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
return $l4;
}

function f820($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 24);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 24);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 20; $t10 = $l3; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l7 + 16; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7 + 12; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l7 + 8; $t16 = $l4; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l7 + 4; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l7; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
return $l7;
}

function f821($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l5 < 28);
if ($t2) { break 1; }
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l5 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 28);
$l5 = $t7;
$t8 = $l5;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5 + 24; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l5 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l3 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l5 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
return $l5;
}

function f822($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 60);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 60);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 4; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7 + 56; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l7 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l4 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l7 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 16; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l7 + 24; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l5; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l7 + 32; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l5 + 8; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l7 + 40; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l5 + 16; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l7 + 48; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l0 + 4; $t34 = $l7; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = 8; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
}

function f823($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 < 52);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l6 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 52);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 48; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l6 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l3 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l6 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l3 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l6 + 24; $t23 = unpack('V', $__hbM, $t21)[1]; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l6 + 28; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l4 + 8; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l6 + 36; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l4 + 16; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l6 + 44; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
return $l6;
}

function f824($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 20);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 20);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 16; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 12; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7 + 8; $t14 = $l4; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l7 + 4; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l7; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = 65; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
}

function f825($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 40);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 40);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 12; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 8; $t12 = $l3; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l7 + 4; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l7; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7 + 36; $t18 = 4294967295; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l7 + 16; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l5 + 8; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l7 + 24; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l5 + 16; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l7 + 32; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
return $l7;
}

function f826($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l8 = unpack('V', $__hbM, $t0)[1];
$t1 = $l8 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l9 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l9 < 64);
if ($t2) { break 1; }
$l9 = (($l9 + 4294967232) & 0xFFFFFFFF) & 4294967292;
$t3 = $l8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l9 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l8 + 16; $t6 = $l9; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 64);
$l9 = $t7;
$t8 = $l9;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l9 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l9; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
__copy($__hbM, ($l9 + 8) & 0xFFFFFFFF, $l3, 36);
$t13 = $l9 + 61; $t14 = $l7; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l9 + 60; $t16 = $l6; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l9 + 52; $t18 = 4294967295; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l9 + 48; $t20 = $l5; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l9 + 44; $t22 = $l4; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
return $l9;
}

function f827($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l7 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l8 < 24);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l8 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 24);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 20; $t10 = $l6; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l8 + 16; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 12; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 8; $t16 = $l4; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l8 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l8; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 35; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f828($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l7 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l8 < 24);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l8 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 24);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 20; $t10 = $l6; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l8 + 16; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 12; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 8; $t16 = $l4; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l8 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l8; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 36; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f829($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l5 < 40);
if ($t2) { break 1; }
$l5 = (($l5 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l5 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 40);
$l5 = $t7;
$t8 = $l5;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5 + 36; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l5 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l3 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l5 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l3 + 16; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l5 + 24; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l3 + 24; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l5 + 32; $t26 = unpack('V', $__hbM, $t24)[1]; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
return $l5;
}

function f830($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = $l1 + 553; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$t2 = $l4 & 16;
if ($t2) { break 1; }
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l5 = ord($__hbM[$t4]);
$t5 = $l1 + 296; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 100);
if ($t6) { break 3; }
f831($l2, $l1, $l3, $l5, $l4);
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
break 2;
} while (false);
$t8 = $l1 + 553; $t9 = $l4 & 239; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
f316(($l2 + 24) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 28; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
$t11 = $l2 + 24; if ($t11 + 1 > $__hbN) __oob($t11);
$l5 = ord($__hbM[$t11]);
$t12 = $l1 + 296; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) !== 100);
if ($t13) { break 2; }
f831(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l5, $l4);
$t14 = $l2 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
$l4 = unpack('V', $__hbM, $t14)[1];
$t15 = $l1 + 553; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = $l1 + 553; $t17 = (ord($__hbM[$t15])) | 16; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
} while (false);
$l5 = 25;
} while (false);
$t18 = $l0; $t19 = $l5; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l0 + 4; $t21 = $l4; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f831($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
do {
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = $l7 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l8 < 8);
if ($t3) { break 1; }
$l8 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t4 = $l7; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l8 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l7 + 16; $t7 = $l8; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l6, 4, 8);
$l8 = $t8;
$t9 = ($l8 === 0);
if ($t9) { break 2; }
} while (false);
$t10 = $l8 + 4; $t11 = $l4; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l8; $t13 = $l3 & 255; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l5 + 28; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l5 + 20; $t17 = 4294967297; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l5 + 16; $t19 = $l8; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
while (true) {
$t20 = f334($l1, 100);
$t21 = ($t20 === 0);
if ($t21) { break 3; }
f316($l5, $l1);
$t22 = $l5; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = $l5 + 4; if ($t23 + 4 > $__hbN) __oob($t23);
f286(($l5 + 16) & 0xFFFFFFFF, ord($__hbM[$t22]), unpack('V', $__hbM, $t23)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l1 + 544; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l1 + 548; if ($t25 + 4 > $__hbN) __oob($t25);
f815(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t24)[1], $l2, unpack('V', $__hbM, $t25)[1], ($l5 + 16) & 0xFFFFFFFF);
$t26 = $l5 + 8; if ($t26 + 1 > $__hbN) __oob($t26);
$l1 = ord($__hbM[$t26]);
$t27 = $l5 + 12; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l0 + 4; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0; $t31 = $l1; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f832($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
do {
do {
$t2 = $l1 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
$t3 = ($l4 + 4294967188) & 0xFFFFFFFF;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } else { break 1; }
} while (false);
$t4 = ($l4 === 101);
if ($t4) { break 2; }
} while (false);
$t5 = f833($l2, $l3);
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
} while (false);
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l4 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 < 12);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t10 = $l4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l1 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l4 + 16; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l5, 4, 12);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 8; $t17 = 4294967295; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 4; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1; $t21 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 4; $t23 = $l1; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0; $t25 = 9; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
}

function f833($l0, $l1) {
$t0 = f447(1073081, 68);
$t1 = f2633($t0, 1073149, 55);
$t2 = f2628($t1, $l0, $l1);
return $t2;
}

function f834($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 553; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$t2 = $l1 + 553; $t3 = $l4 | 16; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
f835(($l2 + 8) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l5 = ord($__hbM[$t4]);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1 + 553; $t7 = $l4; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0 + 16; $t9 = 4294967295; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 12; $t11 = $l6; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; $t13 = $l5; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$t14 = $l1 + 548; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l0 + 4; $t16 = unpack('V', $__hbM, $t14)[1]; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

