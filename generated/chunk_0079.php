<?php
namespace AstroValidation;
function f2747($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 >= (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$l2 = 1;
do {
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l3 < 128);
if ($t5) { break 1; }
$l2 = 2;
$t6 = ($l3 < 2048);
if ($t6) { break 1; }
$l2 = (($l3 < 65536)) ? 3 : 4;
} while (false);
$t7 = $l0 + 20; $t8 = ($l1 + 1) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 24; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 24; $t11 = ((unpack('V', $__hbM, $t9)[1]) + $l2) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
}

function f2748($l0) {
$l1 = 0;
do {
do {
do {
$l1 = ($l0 + 4294967186) & 0xFFFFFFFF;
$t0 = ($l1 > 8);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 337;
if ($t1) { break 2; }
} while (false);
$l1 = 0;
do {
$t2 = ($l0 + 4294967198) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 2; } else { break 1; }
} while (false);
$t3 = ($l0 === 34);
if ($t3) { break 1; }
$t4 = ($l0 === 92);
if ($t4) { break 1; }
$t5 = ($l0 !== 39);
if ($t5) { break 2; }
} while (false);
$l1 = 1;
} while (false);
return $l1;
}

function f2749($l0) {
$l1 = 0;
do {
do {
$t0 = f2748($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = ((($l0 + 4294967248) & 0xFFFFFFFF) < 10);
if ($t2) { break 1; }
do {
$t3 = ($l0 + 4294967179) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 1; } elseif ($t3 === 3) { break 2; } else { break 1; }
} while (false);
$l1 = 1;
$t4 = f2746($l0);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
$l1 = 0;
} while (false);
return $l1;
}

function f2750($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l2 = 4294967295;
do {
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 >= (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$l2 = unpack('V', $__hbM, $t4)[1];
} while (false);
do {
do {
$l2 = (((($l2 + 4294967248) & 0xFFFFFFFF) < 10)) ? $l2 : 4294967295;
$t5 = ($l2 <= 55);
if ($t5) { break 1; }
$l1 = 0;
break 2;
} while (false);
f2747($l1);
$l2 = ($l2 + 4294967248) & 0xFFFFFFFF;
$l1 = 1;
} while (false);
$t6 = $l0 + 4; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
}

function f2751($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f2689(($l4 + 12) & 0xFFFFFFFF, 1062193, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}

function f2752($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 4294967295;
do {
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l4 >= (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
} while (false);
do {
do {
$t5 = f2613($l3);
$l3 = $t5;
$t6 = ($l3 !== 4294967295);
if ($t6) { break 1; }
$l1 = 0;
break 2;
} while (false);
f2747($l1);
f2616(($l2 + 8) & 0xFFFFFFFF, $l3);
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
} while (false);
$t9 = $l0 + 4; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2753($l0, $l1) {
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2667(($l2 + 4) & 0xFFFFFFFF, 1118062, 61);
$t0 = f2632(($l2 + 4) & 0xFFFFFFFF);
$t1 = f2628($t0, $l0, $l1);
$l1 = $t1;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}

function f2754($l0, $l1) {
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2667(($l2 + 4) & 0xFFFFFFFF, 1118201, 31);
$t0 = f2632(($l2 + 4) & 0xFFFFFFFF);
$t1 = f2628($t0, $l0, $l1);
$l1 = $t1;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}

function f2755($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$l5 = 0;
$t1 = $l1 + 20; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$l7 = $l6;
do {
do {
while (true) {
$l8 = 4294967295;
do {
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ($l7 >= (unpack('V', $__hbM, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (((unpack('V', $__hbM, $t4)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
} while (false);
do {
$t6 = f2613($l8);
$l8 = $t6;
$t7 = ($l8 === 4294967295);
if ($t7) { break 1; }
f2616(($l3 + 8) & 0xFFFFFFFF, $l8);
$t8 = $l3 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = ($l5 > 268435455);
if ($t10) { break 3; }
$t11 = $l3 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = ($l5 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((unpack('V', $__hbM, $t11)[1]) + $l7) & 0xFFFFFFFF;
$t12 = ($l5 < $l7);
if ($t12) { break 3; }
f2747($l1);
$t13 = $l1 + 20; if ($t13 + 4 > $__hbN) __oob($t13);
$l7 = unpack('V', $__hbM, $t13)[1];
continue 2;
} while (false);
break;
}
do {
$t14 = ($l7 !== $l6);
if ($t14) { break 1; }
$t15 = $l1 + 24; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ((unpack('V', $__hbM, $t15)[1]) !== $l4);
if ($t16) { break 1; }
$t17 = $l0; $t18 = 0; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
break 3;
} while (false);
$t19 = $l0 + 4; $t20 = $l5; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = 1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
break 2;
} while (false);
$t23 = $l1 + 24; if ($t23 + 4 > $__hbN) __oob($t23);
$l5 = unpack('V', $__hbM, $t23)[1];
$t24 = $l1 + 12; if ($t24 + 4 > $__hbN) __oob($t24);
$l1 = unpack('V', $__hbM, $t24)[1];
f2667(($l3 + 20) & 0xFFFFFFFF, 1118029, 33);
$t25 = f2632(($l3 + 20) & 0xFFFFFFFF);
$t26 = f2628($t25, ($l1 + $l2) & 0xFFFFFFFF, ($l5 + $l1) & 0xFFFFFFFF);
$l1 = $t26;
$t27 = $l0; $t28 = 2; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f2756($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
do {
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 < (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
break 2;
} while (false);
do {
do {
do {
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l3 + 4294967286) & 0xFFFFFFFF;
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 4; } elseif ($t5 === 2) { break 4; } elseif ($t5 === 3) { break 2; } else { break 1; }
} while (false);
$t6 = ((($l3 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t6) { break 2; }
break 3;
} while (false);
$l3 = 13;
$t7 = f2759($l1);
$t8 = ($t7 !== 10);
if ($t8) { break 1; }
$t9 = f2759($l1);
$t10 = ($t9 !== 10);
if ($t10) { break 2; }
f2747($l1);
$l3 = 10;
} while (false);
f2747($l1);
$l2 = 1;
} while (false);
$t11 = $l0 + 4; $t12 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
}

function f2757($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f1330($l0);
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = ((unpack('V', $__hbM, $t3)[1]) + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l1 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l3 + 8; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l1; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l3; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l0 + 8; $t11 = ($l2 + 1) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f2758($l0, $l1, $l2) {
global $__hbM, $__hbN;
do {
do {
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) + $l2) & 0xFFFFFFFF;
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 < (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l2 = unpack('V', $__hbM, $t4)[1];
$l1 = 1;
} while (false);
$t5 = $l0 + 4; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f2759($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = 4294967295;
do {
$t0 = $l0 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) + 1) & 0xFFFFFFFF;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 >= (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
} while (false);
return $l1;
}

function f2760($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 0;
$t0 = $l5 + 20; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
$l8 = $l7 & (($l2 & 0xFFFFFFFF));
$t3 = $l5 + 16; $t4 = $l8; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l14 = __mul64((__shru64($l2, 25)), 72340172838076673);
$t5 = $l4 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l9 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$l10 = 0;
do {
while (true) {
$t7 = (($l4 + $l8) & 0xFFFFFFFF); if ($t7 + 8 > $__hbN) __oob($t7);
$l15 = unpack('P', $__hbM, $t7)[1];
$t8 = $l5 + 24; $t9 = $l15; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$l2 = $l15 ^ $l14;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
$l11 = 0;
$l12 = ((((((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31)) + $l8) & 0xFFFFFFFF) & $l7;
global $__hbT;
$t11 = ($__hbT[$l9])($l3, $l12);
$t12 = $t11;
if ($t12) { break 4; }
$l2 = (__add64($l2, -1)) & $l2;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t13 = ($l6 === 1);
if ($t13) { break 1; }
f1405(($l5 + 8) & 0xFFFFFFFF, $l1, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$t14 = $l5 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l13 = unpack('V', $__hbM, $t14)[1];
$t15 = $l5 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ((unpack('V', $__hbM, $t15)[1]) === 1);
if ($t16) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t17 = ((($l15 & ($l15 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t17) { break 2; }
$l6 = 1;
} while (false);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$t18 = $l5 + 20; $t19 = $l10; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$l8 = (($l8 + $l10) & 0xFFFFFFFF) & $l7;
$t20 = $l5 + 16; $t21 = $l8; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
continue 2;
} while (false);
break;
}
$l11 = 1;
$t22 = f732($l1, $l13);
$l12 = $t22;
} while (false);
$t23 = $l0 + 4; $t24 = $l12; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = $l11; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f2761($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
return (int)(((unpack('V', $__hbM, $t0)[1]) === (unpack('V', $__hbM, $t1)[1])));
}

function f2762($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1; if ($t4 + 8 > $__hbN) __oob($t4);
$l6 = unpack('P', $__hbM, $t4)[1];
do {
while (true) {
$t5 = ($l6 !== 0);
if ($t5) { break 2; }
$l3 = ($l3 + 4294967232) & 0xFFFFFFFF;
$t6 = $l1 + 16; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$t8 = $l1 + 8; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4; if ($t10 + 8 > $__hbN) __oob($t10);
$l6 = ((unpack('P', $__hbM, $t10)[1]) ^ -1) & -9187201950435737472;
$t11 = $l1; $t12 = $l6; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$l4 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 24; $t14 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1; $t16 = (__add64($l6, -1)) & $l6; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$l4 = ($l3 - ((((__ctz64($l6)) & 0xFFFFFFFF)) & 120)) & 0xFFFFFFFF;
$l1 = ($l4 + 4294967288) & 0xFFFFFFFF;
} while (false);
$t17 = $l0 + 4; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
}

function f2763($l0, $l1) {
$t0 = f2979($l1, 1118232, 2);
return $t0;
}

function f2764($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2976($l1, 1118252, 17, ($l2 + 12) & 0xFFFFFFFF, 1118236);
$l0 = $t2;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2765($l0, $l1) {
global $__hbM, $__hbN;
f2766(($l0 + 24) & 0xFFFFFFFF);
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 32; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0 + 24; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
return $l0;
}

function f2766($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
f2767($l0);
} while (false);
}

function f2767($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f1769($l0);
} while (false);
}

function f2768($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = f130($l0, $l1);
$s0 = $t2;
return $s0;
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f3018(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], $l1);
return $t5;
}

function f2769($l0, $l1, $l2, $l3, $l4) {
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

function f2770($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 136; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0 + 80; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 76; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 68; $t7 = 4; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0 + 64; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 60; $t11 = 0; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 52; $t13 = 4; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l0 + 48; $t15 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 44; $t17 = 0; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 36; $t19 = 4; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l0 + 32; $t21 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 28; $t23 = 0; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 20; $t25 = 4; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l0 + 16; $t27 = $l1; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = 0 + 1118296; if ($t28 + 8 > $__hbN) __oob($t28);
$l2 = unpack('P', $__hbM, $t28)[1];
$t29 = $l0; $t30 = $l2; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$t31 = 0 + 1118304; if ($t31 + 8 > $__hbN) __oob($t31);
$l3 = unpack('P', $__hbM, $t31)[1];
$t32 = $l0 + 8; $t33 = $l3; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$t34 = $l0 + 100; $t35 = $l1; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 112; $t37 = 0; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 116; $t39 = $l1; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 128; $t41 = 0; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 132; $t43 = $l1; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 104; $t45 = 4; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l0 + 120; $t47 = 4; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = $l0 + 92; $t49 = $l3; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
$t50 = $l0 + 84; $t51 = $l2; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
}

function f2771($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l1 + 12; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l2; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l2 + 12; $t6 = 7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 8; $t8 = 1118281; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = f2772($l2, ($l2 + 8) & 0xFFFFFFFF);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = $l1 + 4; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$l3 = 1;
} while (false);
$t14 = $l0; $t15 = $l3; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2772($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f586(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
return $t4;
}

function f2773($l0) {
$l1 = 0;
$l1 = 1;
do {
do {
$t0 = ($l0 + 4294967286) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 1; } elseif ($t0 === 3) { break 2; } else { break 1; }
} while (false);
$l1 = (int)((($l0 & 2097150) === 8232));
} while (false);
return $l1;
}

function f2774($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f634(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return ($l0 & 1) ? $l2 : 4294967295;
}

function f2775($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ((($l4 - $l5) & 0xFFFFFFFF) !== ((int)(($l0 !== 4294967295))));
if ($t2) { break 1; }
$t3 = $l2 + 16; $t4 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 12; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l2 + 20; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l1 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 28; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
do {
while (true) {
$t13 = f3017(($l2 + 12) & 0xFFFFFFFF);
$l1 = $t13;
$t14 = ($l0 === 4294967295);
if ($t14) { break 2; }
$l1 = (int)(($l0 === $l1));
$l0 = 4294967295;
$t15 = $l1;
if ($t15) { continue 1; }
break;
}
$l3 = 0;
break 2;
} while (false);
$l3 = (int)(($l1 === 4294967295));
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}

function f2776($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 12; $t3 = ($l1 + $l2) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l4 = ($l3 + 24) & 0xFFFFFFFF;
do {
do {
while (true) {
$t4 = f2774(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t4;
$t5 = ($l5 === 4294967295);
if ($t5) { break 2; }
f2998(($l3 + 36) & 0xFFFFFFFF, $l5);
$t6 = $l3 + 36; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l4; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l3 + 44; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
$t10 = $l4 + 8; $t11 = $l6; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 16; $t13 = 0; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 40; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l3 + 20; $t16 = ($l6) ? 3 : ((unpack('V', $__hbM, $t14)[1]) ? 2 : 1); if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f2775($l5, ($l3 + 16) & 0xFFFFFFFF);
$t18 = $t17;
if ($t18) { continue 1; }
break;
}
f2939($l0, $l1, $l2);
break 2;
} while (false);
$t19 = $l0 + 8; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 4294967295; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f2777($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = ($l1 >= 128);
if ($t2) { break 1; }
$l5 = 1;
break 2;
} while (false);
do {
$t3 = ($l1 >= 2048);
if ($t3) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = (($l1 < 65536)) ? 3 : 4;
} while (false);
f217($l1, ($l4 + 12) & 0xFFFFFFFF);
$t4 = $l4 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = $l0 + 24; $t6 = $l5; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l0 + 20; $t8 = $l6; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 16; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 12; $t12 = 0; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 8; $t14 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 4; $t16 = $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f2778($l0, $l1, $l2, $l3, $l4) {
f2982($l0, $l3, $l4, $l1, $l2);
}

function f2779($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$t0 = $l0 + 20; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 8; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l0; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l0 + 16; $t11 = ($l3 - $l2) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f2780($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$t0 = $l0 + 20; $t1 = 1; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 8; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l0; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l0 + 16; $t11 = ($l3 - $l2) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f2781($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0 + 20; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0 + 12; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = 4294967295; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 16; $t7 = ($l2 - $l1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f2782($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
while (true) {
$t4 = f2544(($l3 + 8) & 0xFFFFFFFF);
$l1 = $t4;
$t5 = ($l1 === 4294967295);
if ($t5) { break 2; }
do {
$t6 = $l0 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = $l0; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ($l2 !== (unpack('V', $__hbM, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l3 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = ((unpack('V', $__hbM, $t9)[1]) - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
f1321($l0, (((($l4 >> (2 & 31)) + ((int)((($l4 & 3) !== 0)))) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF);
} while (false);
$t11 = $l0 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = (((unpack('V', $__hbM, $t11)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 8; $t15 = ($l2 + 1) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2783($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$t0 = $l0 + 4; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l2 = ($l1 - $l3) & 0xFFFFFFFF;
$t2 = $l0; $t3 = (($l2 > $l1)) ? 0 : $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f2784($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f757(($l5 + 8) & 0xFFFFFFFF, $l3, $l4, $l1, $l2, 1129152);
$t0 = $l5 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f2785($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$t0 = $l0; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l1 = ($l2 + $l3) & 0xFFFFFFFF;
$t2 = $l0 + 4; $t3 = (($l1 < $l2)) ? 4294967295 : $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f2786($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 4; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f2787($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$t0 = $l0 + 4; $t1 = (($l2 > $l4)) ? $l2 : $l4; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0; $t3 = (($l1 < $l3)) ? $l1 : $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f2788($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0 + 4; $t1 = ($l2 + $l1) & 0xFFFFFFFF; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f2789($l0) {
return (int)((($l0 & 65280) === 768));
}

function f2790($l0) {
return (int)((($l0 & 255) === 0));
}

function f2791($l0) {
return (int)((($l0 & 65280) === 512));
}

function f2792($l0) {
return (int)((($l0 & 16711680) === 131072));
}

function f2793($l0) {
return (int)((($l0 & 65280) === 256));
}

function f2794($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2833(($l2 + 4) & 0xFFFFFFFF, $l1, 0, 4, 4);
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l2 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) !== 1);
if ($t2) { break 1; }
$t3 = $l2 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l1, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 4; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2795($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 16; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 12; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
$t4 = f2544(($l3 + 12) & 0xFFFFFFFF);
$l2 = $t4;
$t5 = ($l2 === 4294967295);
if ($t5) { break 1; }
$t6 = $l3 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = $l3 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$l5 = ($l1 - $l4) & 0xFFFFFFFF;
$l5 = (($l5 >> (2 & 31)) + ((int)((($l5 & 3) !== 0)))) & 0xFFFFFFFF;
f2794($l3, (((($l5 > 3)) ? $l5 : 3) + 1) & 0xFFFFFFFF);
$t8 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
$t9 = $l3 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
$t10 = $l6; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 28; $t13 = 1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 24; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 20; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
f2782(($l3 + 20) & 0xFFFFFFFF, $l4, $l1);
$t18 = $l3 + 28; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 20; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l0; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
break 2;
} while (false);
$t24 = $l0 + 8; $t25 = 0; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = 17179869184; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f2796($l0, $l1, $l2) {
f2795($l0, $l1, $l2);
}

function f2797($l0) {
return 4278190080;
}

function f2798($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = f3018(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], $l1);
return $t2;
}

function f2799($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; $t6 = (((unpack('V', $__hbM, $t4)[1]) === 4294967295)) ? 0 : (unpack('V', $__hbM, $t3)[1]); if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
}

function f2800($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f1769($l0);
} while (false);
}

function f2801($l0, $l1, $l2) {
$t0 = f2956($l0, 1129204, $l1, $l2);
return $t0;
}

function f2802($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
f2833(($l4 + 4) & 0xFFFFFFFF, $l1, 0, $l2, $l3);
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

function f2803($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$t1 = $l0 + 8; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 4294967296; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
break 2;
} while (false);
do {
do {
$l6 = __mul64($l2, $l3);
$t5 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
if ($t5) { break 1; }
$l5 = ($l6 & 0xFFFFFFFF);
f2802(($l4 + 8) & 0xFFFFFFFF, $l5, 1, 1);
$t6 = $l4 + 28; $t7 = 0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l4 + 20; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
f2846(($l4 + 20) & 0xFFFFFFFF, $l1, ($l1 + $l2) & 0xFFFFFFFF);
do {
while (true) {
do {
$l3 = $l3 >> (1 & 31);
$t11 = $l3;
if ($t11) { break 1; }
$t12 = $l4 + 28; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l5 !== $l3);
if ($t13) { break 3; }
break 5;
} while (false);
do {
$t14 = $l4 + 28; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$t16 = $l4 + 24; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
__copy($__hbM, ($l1 + $l2) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t17 = $l4 + 28; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l4 + 28; $t19 = ((unpack('V', $__hbM, $t17)[1]) << (1 & 31)) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l2 = ($l5 - $l3) & 0xFFFFFFFF;
$t20 = ($l2 === 0);
if ($t20) { break 1; }
$t21 = $l4 + 24; if ($t21 + 4 > $__hbN) __oob($t21);
$l1 = unpack('V', $__hbM, $t21)[1];
__copy($__hbM, ($l1 + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t22 = $l4 + 28; $t23 = $l5; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
f2989(1129168, 17, 1129188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l4 + 28; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l0 + 8; $t26 = unpack('V', $__hbM, $t24)[1]; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 20; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f2804($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = ($l1 >= 128);
if ($t1) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t2 = ($l1 >= 2048);
if ($t2) { break 1; }
$l3 = 2;
break 2;
} while (false);
$l3 = (($l1 < 65536)) ? 3 : 4;
} while (false);
f2840($l0, $l3);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f217($l1, ((unpack('V', $__hbM, $t3)[1]) + $l2) & 0xFFFFFFFF);
$t4 = $l0 + 8; $t5 = ($l3 + $l2) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f2805($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 !== $l3);
if ($t2) { break 1; }
break 2;
} while (false);
$t3 = $l1; $t4 = ($l2 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2; if ($t5 + 1 > $__hbN) __oob($t5);
$l1 = ord($__hbM[$t5]);
} while (false);
$t6 = $l0 + 1; $t7 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0; $t9 = (int)(($l2 !== $l3)); if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
}

function f2806($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2835($l0, $l2, $l1, 4, 24);
} while (false);
}

function f2807($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__hbM, $l0, $l2, $l1);
} while (false);
return;
} while (false);
f3006($l1, $l3, $l4);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2808($l0, $l1) {
return (((((($l1 + $l0) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l1) & 0xFFFFFFFF)) - $l0) & 0xFFFFFFFF;
}

function f2809($l0) {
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
f2800($l0);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2810($l0) {
f2828($l0, 4, 24);
}

function f2811($l0) {
throw new \RuntimeException('wasm trap: unreachable');
}

function f2812($l0) {
global $__hbM, $__hbN;
$t0 = $l0 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
return unpack('V', $__hbM, $t0)[1];
}

function f2813($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2799(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2814($l0) {
global $__hbM, $__hbN;
$t0 = $l0 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
return unpack('V', $__hbM, $t0)[1];
}

function f2815($l0, $l1) {
f2804($l0, $l1);
return 0;
}

function f2816($l0, $l1, $l2) {
f239($l0, $l1, $l2);
return 0;
}

function f2817($l0, $l1, $l2) {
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
$l4 = 0;
$t0 = $l3 + 32; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 24; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 16; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 20; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 28; $t9 = ($l1 + $l2) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l5 = ($l3 + 24) & 0xFFFFFFFF;
do {
while (true) {
$t10 = $l3 + 24; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
$t11 = $l3 + 28; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
f2818(($l3 + 8) & 0xFFFFFFFF, $l5);
do {
$t12 = $l3 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 !== 4294967295);
if ($t13) { break 1; }
$l8 = 0;
break 3;
} while (false);
$t14 = $l3 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l8 = unpack('V', $__hbM, $t14)[1];
$t15 = f2819($l2);
$t16 = $t15;
if ($t16) { continue 1; }
break;
}
$t17 = $l3 + 24; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l3 + 28; if ($t18 + 4 > $__hbN) __oob($t18);
$l4 = ((((((($l7 - $l6) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF) + (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF) - (unpack('V', $__hbM, $t18)[1])) & 0xFFFFFFFF;
} while (false);
f2820(($l3 + 36) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$t19 = $l3 + 44; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l3 + 36; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l0 + 4; $t22 = (((unpack('V', $__hbM, $t20)[1]) ? (unpack('V', $__hbM, $t19)[1]) : $l4) - $l8) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = ($l1 + $l8) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f2818($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
f634(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 1);
if ($t3) { break 1; }
$l5 = 4294967295;
break 2;
} while (false);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l1 + 8; $t9 = ((((($l6 + $l4) & 0xFFFFFFFF) - (($l3 + (unpack('V', $__hbM, $t6)[1])) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (unpack('V', $__hbM, $t7)[1])) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l6; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

