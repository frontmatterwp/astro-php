<?php
namespace AstroPHP\Internal\Generated;
function f936($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f283($l1, 107);
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
f283($l1, 130);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f884($l2, $l1, unpack('V', $__astroPHP_M, $t3)[1]);
$t4 = $l1 + 548; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l8 = ord($__astroPHP_M[$t6]);
do {
$t7 = $l1 + 543; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (((((ord($__astroPHP_M[$t7])) + 4294967291) & 0xFFFFFFFF) & 255) > 1);
if ($t8) { break 1; }
$t9 = f1231($l3, $l6);
f306(($l1 + 320) & 0xFFFFFFFF, $t9);
} while (false);
do {
do {
$t10 = $l1 + 544; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l9 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l9 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l10 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l10 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l1 < 28);
if ($t13) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t14 = $l10; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l1 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l10 + 16; $t17 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = f2853($l9, 4, 28);
$l1 = $t18;
$t19 = $l1;
if ($t19) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l1 + 24; $t21 = 4294967295; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 16; $t23 = $l8; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l1 + 8; $t25 = $l5; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l1 + 4; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1; $t29 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 20; $t31 = $l7; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 12; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 36; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f937($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
f857(($l3 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f858($l3, $l1, $l4, ord($__astroPHP_M[$t1]), unpack('V', $__astroPHP_M, $t2)[1], $l2, 1);
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l1 = ord($__astroPHP_M[$t3]);
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 4; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f938($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070380, 69);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f939($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1060495, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$t10 = f2633($t9, 1074028, 30);
$l1 = $t10;
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f940($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1075801, 30);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f941($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l13 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = f334($l1, 126);
$t2 = $t1;
if ($t2) { break 1; }
$l1 = $l4;
break 2;
} while (false);
$t3 = $l1 + 553; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l7 = ord($__astroPHP_M[$t3]);
$t4 = $l1 + 553; $t5 = $l7 | 1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
f942(($l6 + 8) & 0xFFFFFFFF, $l1, 0);
$t6 = $l6 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l6 + 8; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l9 = ord($__astroPHP_M[$t7]);
$t8 = $l1 + 553; $t9 = $l7; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
f801($l1, ($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF));
f942($l6, $l1, $l5);
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l6 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l10 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l11 = ord($__astroPHP_M[$t12]);
do {
do {
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l12 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l12 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l5 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l1 < 36);
if ($t16) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t17 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l1 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
$t19 = $l5 + 16; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = f2853($l12, 4, 36);
$l1 = $t21;
$t22 = ($l1 === 0);
if ($t22) { break 3; }
} while (false);
$t23 = $l1 + 32; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 28; $t26 = $l10; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 24; $t28 = $l11; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 20; $t30 = $l8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 16; $t32 = $l9; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l1 + 12; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 8; $t36 = $l3; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$t37 = $l1 + 4; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l3 = 18;
} while (false);
$t41 = $l0 + 4; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = $l3; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$__astroPHP_G0 = ($l6 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f942($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 206; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 207; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l5 = ord($__astroPHP_M[$t1]);
do {
do {
do {
$t2 = f839($l1);
$t3 = $t2;
if ($t3) { break 1; }
f947(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
$t4 = $l3 + 48; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = ord($__astroPHP_M[$t4]);
$t5 = ($l6 === 255);
if ($t5) { break 1; }
$t6 = $l3 + 52; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l6 !== 11);
if ($t7) { break 4; }
$t8 = (($l5 & 1) === 0);
if ($t8) { break 4; }
$t9 = $l1 + 34; $t10 = 1; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$l6 = 11;
break 4;
} while (false);
f948(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
do {
$t11 = $l3 + 40; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l6 = ord($__astroPHP_M[$t11]);
$t12 = ($l6 === 255);
if ($t12) { break 1; }
$t13 = $l3 + 44; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l6 !== 11);
if ($t14) { break 4; }
$t15 = (($l5 & 1) === 0);
if ($t15) { break 4; }
$t16 = $l1 + 34; $t17 = 1; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$l6 = 11;
break 4;
} while (false);
$t18 = $l1 + 288; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 296; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l7 = ord($__astroPHP_M[$t19]);
f918(($l3 + 32) & 0xFFFFFFFF, $l1, 1);
$t20 = $l3 + 36; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l3 + 32; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l9 = ord($__astroPHP_M[$t21]);
$l10 = 0;
do {
$t22 = ($l7 !== 110);
if ($t22) { break 1; }
$t23 = $l3 + 64; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 548; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l3 + 68; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l10 = 1;
} while (false);
$t28 = $l3 + 60; $t29 = $l10; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
do {
do {
do {
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l10 = ord($__astroPHP_M[$t30]);
$t31 = ($l10 !== 148);
if ($t31) { break 1; }
$t32 = (($l9 & 255) === 7);
if ($t32) { break 2; }
} while (false);
$t33 = f949($l10);
$t34 = $t33;
if ($t34) { break 2; }
f941(($l3 + 24) & 0xFFFFFFFF, $l1, $l6, $l9, $l8, $l2);
$t35 = $l3 + 28; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l3 + 76; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 24; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l6 = ord($__astroPHP_M[$t38]);
$t39 = $l3 + 72; $t40 = $l6; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
$t41 = $l4 & 1;
if ($t41) { break 3; }
break 5;
} while (false);
f950(($l3 + 8) & 0xFFFFFFFF, $l1, $l6, $l8, 0, $l2);
$l6 = 11;
$t42 = $l3 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = (($l5 & 1) === 0);
if ($t43) { break 5; }
$t44 = $l1 + 34; $t45 = 1; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
break 5;
} while (false);
f943(($l3 + 16) & 0xFFFFFFFF, $l1, $l6, $l9, $l8, ($l3 + 60) & 0xFFFFFFFF, $l2);
$l6 = 12;
$t46 = $l3 + 20; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l1 = unpack('V', $__astroPHP_M, $t46)[1];
break 4;
} while (false);
f885(($l3 + 72) & 0xFFFFFFFF);
$t47 = $l3 + 72; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l6 = ord($__astroPHP_M[$t47]);
break 2;
} while (false);
f951($l3, $l1);
$l6 = 30;
$t48 = $l3 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = unpack('V', $__astroPHP_M, $t48)[1];
break 2;
} while (false);
do {
$t49 = (($l5 & 1) === 0);
if ($t49) { break 1; }
do {
$l1 = $l6 & 255;
$t50 = ($l1 === 19);
if ($t50) { break 1; }
$t51 = ($l1 !== 11);
if ($t51) { break 2; }
$t52 = $l3 + 76; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = (unpack('V', $__astroPHP_M, $t52)[1]) + 34; $t54 = 1; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
break 2;
} while (false);
$t55 = $l3 + 76; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = (unpack('V', $__astroPHP_M, $t55)[1]) + 68; $t57 = 1; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
} while (false);
$t58 = $l3 + 76; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
} while (false);
$t59 = $l0; $t60 = $l6; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = $l0 + 4; $t62 = $l1; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f943($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = f944(ord($__astroPHP_M[$t0]));
$l8 = $t1;
do {
$t2 = $l5; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
do {
$l9 = $l3 & 255;
$t4 = ($l9 === 10);
if ($t4) { break 1; }
$t5 = ($l9 !== 23);
if ($t5) { break 2; }
} while (false);
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = f945(unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t8);
} while (false);
f946(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l1);
$t9 = $l7 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l7 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l4 = ord($__astroPHP_M[$t10]);
f337($l1);
f942($l7, $l1, $l6);
$t11 = $l1 + 548; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l7 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l10 = ord($__astroPHP_M[$t13]);
do {
do {
do {
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l11 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l11 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l1 < 32);
if ($t17) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l1 < (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 1; }
$t20 = $l3 + 16; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = f2853($l11, 4, 32);
$l1 = $t22;
$t23 = ($l1 === 0);
if ($t23) { break 2; }
} while (false);
$t24 = $l1 + 28; $t25 = $l8 & 255; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l1 + 24; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 16; $t29 = $l10; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = $l1 + 8; $t31 = $l4; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l1 + 4; $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 20; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1 + 12; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 4; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = 12; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f944($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l2 = $l0 & 255;
$t2 = ($l2 + 4294967182) & 0xFFFFFFFF;
if ($t2 === 0) { break 6; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 2; } elseif ($t2 === 4) { break 7; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 9; } elseif ($t2 === 9) { break 2; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 10; } elseif ($t2 === 12) { break 2; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 11; } else { break 1; }
} while (false);
do {
$t3 = ($l2 + 4294967160) & 0xFFFFFFFF;
if ($t3 === 0) { break 12; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 13; } elseif ($t3 === 4) { break 14; } elseif ($t3 === 5) { break 2; } elseif ($t3 === 6) { break 15; } elseif ($t3 === 7) { break 2; } elseif ($t3 === 8) { break 2; } elseif ($t3 === 9) { break 16; } elseif ($t3 === 10) { break 17; } else { break 1; }
} while (false);
$l0 = 14;
$t4 = ($l2 + 4294967202) & 0xFFFFFFFF;
if ($t4 === 0) { break 17; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 1; } elseif ($t4 === 3) { break 1; } elseif ($t4 === 4) { break 3; } elseif ($t4 === 5) { break 1; } elseif ($t4 === 6) { break 1; } elseif ($t4 === 7) { break 1; } elseif ($t4 === 8) { break 1; } elseif ($t4 === 9) { break 4; } else { break 1; }
} while (false);
$t5 = $l1 + 12; $t6 = 23; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; $t8 = ($l1 + 7) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f2957(1049314, ($l1 + 8) & 0xFFFFFFFF, 1080216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 12;
break 15;
} while (false);
$l0 = 11;
break 14;
} while (false);
$l0 = 0;
break 13;
} while (false);
$l0 = 2;
break 12;
} while (false);
$l0 = 5;
break 11;
} while (false);
$l0 = 13;
break 10;
} while (false);
$l0 = 10;
break 9;
} while (false);
$l0 = 1;
break 8;
} while (false);
$l0 = 15;
break 7;
} while (false);
$l0 = 7;
break 6;
} while (false);
$l0 = 9;
break 5;
} while (false);
$l0 = 8;
break 4;
} while (false);
$l0 = 4;
break 3;
} while (false);
$l0 = 6;
break 2;
} while (false);
$l0 = 3;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f945($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070449, 32);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f946($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
$l5 = $l1 & 255;
$t0 = ($l5 === 10);
if ($t0) { break 1; }
$t1 = ($l5 === 23);
if ($t1) { break 2; }
f889(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t2 = $l4 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
break 3;
} while (false);
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l4 + 72; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l4 + 64; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l4 + 56; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l2; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l4 + 48; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
f1431(($l4 + 16) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l3);
do {
do {
$t16 = $l3 + 544; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l1 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l3 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l2 < 32);
if ($t19) { break 1; }
$l2 = (($l2 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l2 < (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l3 + 16; $t23 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
$t24 = f2853($l1, 4, 32);
$l2 = $t24;
$t25 = ($l2 === 0);
if ($t25) { break 4; }
} while (false);
$t26 = $l4 + 40; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l2 + 24; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l4 + 32; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l2 + 16; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l4 + 24; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l2 + 8; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l4 + 16; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l2; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$l3 = 8;
break 2;
} while (false);
$t38 = $l2 + 24; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l4 + 72; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 16; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l4 + 64; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l2 + 8; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l4 + 56; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l2; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l4 + 48; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
f1432(($l4 + 16) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l3);
do {
do {
$t50 = $l3 + 544; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l1 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l3 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l3 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l2 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l2 < 32);
if ($t53) { break 1; }
$l2 = (($l2 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t54 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l2 < (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
$t56 = $l3 + 16; $t57 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
break 2;
} while (false);
$t58 = f2853($l1, 4, 32);
$l2 = $t58;
$t59 = ($l2 === 0);
if ($t59) { break 3; }
} while (false);
$t60 = $l4 + 40; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l2 + 24; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l4 + 32; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l2 + 16; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l4 + 24; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l2 + 8; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l4 + 16; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l2; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$l3 = 9;
} while (false);
$t72 = $l0; $t73 = $l3; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
$t74 = $l0 + 4; $t75 = $l2; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f947($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = 255;
$l5 = 0;
do {
do {
do {
$t0 = f983($l1);
$t1 = $t0 & 255;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 2; } else { break 1; }
} while (false);
f984($l3, $l1, 1);
$l4 = 11;
$t2 = $l3 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
f986(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l4 = ord($__astroPHP_M[$t4]);
} while (false);
$t5 = $l0 + 4; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f948($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = 255;
$l5 = 0;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 39);
if ($t1) { break 1; }
$t2 = f351($l1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
f337($l1);
f918(($l3 + 8) & 0xFFFFFFFF, $l1, 1);
do {
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) !== 7);
if ($t6) { break 1; }
do {
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = f303(($l5 + 8) & 0xFFFFFFFF, 1065816);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l5 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = f911(1065728, 5, unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t12);
} while (false);
f950($l3, $l1, $l6, $l5, 1, $l2);
$l4 = 11;
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
break 2;
} while (false);
f243($l1);
} while (false);
$t14 = $l0 + 4; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l4; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f949($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
do {
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967202) & 0xFFFFFFFF;
$t0 = ($l0 > 31);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 2567963155;
if ($t1) { break 2; }
} while (false);
$l0 = 0;
$l1 = ($l1 + 4294967168) & 0xFFFFFFFF;
$t2 = ($l1 > 18);
if ($t2) { break 2; }
$t3 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 416001) === 0);
if ($t3) { break 2; }
} while (false);
$l0 = 1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f950($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l3 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l8 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l9 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l6 + 16; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l6 + 8; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = f410($l9, $l8, $l7, ($l6 + 8) & 0xFFFFFFFF);
$l10 = $t9;
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l11 = unpack('V', $__astroPHP_M, $t11)[1];
do {
do {
do {
$t12 = $l9 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l7 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l3 < 48);
if ($t14) { break 1; }
$l3 = (($l3 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t15 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l3 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l7 + 16; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = f2853($l9, 4, 48);
$l3 = $t19;
$t20 = ($l3 === 0);
if ($t20) { break 2; }
} while (false);
$t21 = $l3 + 40; $t22 = 280379760050175; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l3 + 32; $t24 = 0; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l3 + 28; $t26 = $l10; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 24; $t28 = 0; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l3 + 20; $t30 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 16; $t32 = 0; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 8; $t34 = 4; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l3 + 4; $t36 = $l8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3; $t38 = $l11; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
do {
do {
$t39 = $l9 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l10 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l10 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l7 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l7 < 36);
if ($t41) { break 1; }
$l7 = (($l7 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t42 = $l10; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l7 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l10 + 16; $t45 = $l7; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = f2853($l9, 4, 36);
$l7 = $t46;
$t47 = ($l7 === 0);
if ($t47) { break 2; }
} while (false);
$t48 = $l7 + 32; $t49 = 2; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = $l7 + 24; $t51 = -4294967296; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l7 + 20; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l7 + 12; $t55 = 4294967297; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l7 + 8; $t57 = $l3; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l7 + 4; $t59 = $l8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l7; $t61 = $l11; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
do {
$t62 = $l1 + 296; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = (((unpack('P', $__astroPHP_M, $t62)[1]) & 256) === 0);
if ($t63) { break 1; }
$t64 = $l1 + 288; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$l12 = unpack('P', $__astroPHP_M, $t64)[1];
$t65 = f975(($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t65);
} while (false);
f283($l1, 148);
$t66 = $l6 + 24; $t67 = $l4; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
$t68 = $l6 + 8; $t69 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l6 + 12; $t71 = 0; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l6 + 20; $t73 = $l2; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
f973($l6, $l1, ($l6 + 8) & 0xFFFFFFFF, $l5);
$t74 = $l6; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$l3 = ord($__astroPHP_M[$t74]);
$t75 = $l6 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l0 + 4; $t77 = unpack('V', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0; $t79 = $l3; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$__astroPHP_G0 = ($l6 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f951($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f337($l1);
do {
$t1 = $l1 + 553; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = (ord($__astroPHP_M[$t1])) & 2;
$t2 = $l4;
if ($t2) { break 1; }
f2788(($l2 + 8) & 0xFFFFFFFF, $l3, 5);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f1375(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
} while (false);
$l5 = 0;
$l6 = 255;
do {
do {
$t6 = $l1 + 297; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (((ord($__astroPHP_M[$t6])) & 1) === 0);
if ($t7) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t8 = f334($l1, 143);
$l8 = $t8;
do {
do {
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l5 = ord($__astroPHP_M[$t9]);
$t10 = ((($l5 + 4294967165) & 0xFFFFFFFF) < 4);
if ($t10) { break 1; }
$t11 = ((($l5 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t11) { break 1; }
$t12 = $l5;
if ($t12) { break 2; }
} while (false);
$l7 = 0;
$l5 = 0;
$t13 = ($l8 === 0);
if ($t13) { break 2; }
} while (false);
$t14 = $l1 + 553; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 553; $t16 = (ord($__astroPHP_M[$t14])) | 2; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
f316($l2, $l1);
$t17 = $l2 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l6 = ord($__astroPHP_M[$t18]);
$t19 = $l1 + 553; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 553; $t21 = ((ord($__astroPHP_M[$t19])) & 253) | $l4; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$l5 = $l8;
} while (false);
$t22 = $l1 + 548; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l8 = unpack('V', $__astroPHP_M, $t22)[1];
do {
do {
$t23 = $l1 + 544; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l9 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l9 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l4 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l4 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l1 < 24);
if ($t26) { break 1; }
$l1 = (($l1 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t27 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l1 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l4 + 16; $t30 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$t31 = f2853($l9, 4, 24);
$l1 = $t31;
$t32 = $l1;
if ($t32) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l1 + 20; $t34 = $l5; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l1 + 16; $t36 = 4294967295; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 12; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 8; $t40 = $l6; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
$t41 = $l1 + 4; $t42 = $l8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1; $t44 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0 + 4; $t46 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = 30; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f952($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f953($l3, $l1, $l2);
f807($l1);
$t0 = $l1 + 548; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 4; $t2 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = (($l2 & 255) === 0);
if ($t3) { break 1; }
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f954(unpack('V', $__astroPHP_M, $t4)[1], $l4);
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
} while (false);
$t6 = f382($l1, $l3);
$t7 = $l0 + 4; $t8 = $t6; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = 32; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f953($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l7 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = f334($l1, 5);
$l4 = $t1;
f283($l1, 75);
$t2 = $l3 + 56; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 48; $t5 = 4; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l3 + 60; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l4 = ($l4) ? 4 : 3;
$l5 = ($l1 + 320) & 0xFFFFFFFF;
$l6 = ($l3 + 20) & 0xFFFFFFFF;
$l2 = (int)((($l2 & 255) !== 6));
while (true) {
\AstroPHP\Internal\Budget::tick();
f955(($l3 + 12) & 0xFFFFFFFF, $l1, $l2, $l4);
do {
$t9 = $l3 + 20; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) === 0);
if ($t10) { break 1; }
f2577($l3, $l6);
$t11 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l3 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = f956(unpack('V', $__astroPHP_M, $t11)[1], unpack('V', $__astroPHP_M, $t12)[1]);
f306($l5, $t13);
} while (false);
f717(($l3 + 48) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF);
$t14 = f334($l1, 100);
$t15 = $t14;
if ($t15) { continue 1; }
break;
}
$t16 = $l0; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 48; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l3 + 56; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 16; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l0 + 29; $t25 = 0; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l0 + 28; $t27 = $l4; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l0 + 24; $t29 = 4294967295; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 548; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 4; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f954($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1077813, 63);
$t1 = f2633($t0, 1077876, 42);
$t2 = f2628($t1, $l0, $l1);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f955($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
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
$l16 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
f961(($l4 + 16) & 0xFFFFFFFF, $l1);
$t1 = $l4 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l7 = ord($__astroPHP_M[$t2]);
do {
do {
$t3 = $l1 + 552; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 1);
if ($t4) { break 1; }
$l8 = 0;
$l9 = 0;
break 2;
} while (false);
$t5 = $l1 + 288; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l14 = unpack('P', $__astroPHP_M, $t5)[1];
$l9 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l15 = unpack('P', $__astroPHP_M, $t6)[1];
$l10 = ($l15 & 0xFFFFFFFF);
$l11 = ($l14 & 0xFFFFFFFF);
$l8 = 0;
do {
do {
$t7 = $l7 & 255;
if ($t7) { break 1; }
$t8 = (($l15 & 256) !== 0);
if ($t8) { break 1; }
$l16 = __shru64($l14, 32);
do {
$l10 = ($l15 & 0xFFFFFFFF);
$t9 = (($l10 & 255) === 96);
if ($t9) { break 1; }
$l9 = ($l16 & 0xFFFFFFFF);
break 3;
} while (false);
$l12 = ($l16 & 0xFFFFFFFF);
f337($l1);
$t10 = $l1 + 288; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l15 = unpack('P', $__astroPHP_M, $t10)[1];
$l9 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$l13 = ($l14 & 0xFFFFFFFF);
$t11 = $l1 + 296; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l10 = unpack('V', $__astroPHP_M, $t11)[1];
$l11 = ($l15 & 0xFFFFFFFF);
$l8 = 1;
break 2;
} while (false);
} while (false);
do {
$t12 = (($l10 & 255) !== 126);
if ($t12) { break 1; }
$t13 = f962($l11, $l9);
f306(($l1 + 320) & 0xFFFFFFFF, $t13);
f337($l1);
} while (false);
$t14 = f963($l1);
$l9 = $t14;
} while (false);
do {
do {
$t15 = f334($l1, 103);
$t16 = $t15;
if ($t16) { break 1; }
$l10 = 255;
break 2;
} while (false);
f316(($l4 + 8) & 0xFFFFFFFF, $l1);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l11 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l10 = ord($__astroPHP_M[$t18]);
} while (false);
$t19 = $l4 + 61; $t20 = $l8; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l4 + 60; $t22 = $l3; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l4 + 56; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 52; $t26 = $l11; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 48; $t28 = $l10; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l4 + 44; $t30 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 40; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4 + 36; $t34 = $l7; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l4 + 28; $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 548; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l4 + 32; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
$t40 = $l1 + 553; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$t41 = (((ord($__astroPHP_M[$t40])) & 64) === 0);
if ($t41) { break 1; }
$t42 = (($l10 & 255) === 255);
if ($t42) { break 1; }
$t43 = f2563($l3);
$l10 = $t43;
do {
$t44 = $l9;
if ($t44) { break 1; }
$t45 = $l10;
if ($t45) { break 2; }
} while (false);
f2577($l4, ($l4 + 48) & 0xFFFFFFFF);
$t46 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l4 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = f964(unpack('V', $__astroPHP_M, $t46)[1], unpack('V', $__astroPHP_M, $t47)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t48);
} while (false);
do {
$t49 = ($l2 === 0);
if ($t49) { break 1; }
f957($l1, ($l4 + 28) & 0xFFFFFFFF);
} while (false);
do {
$t50 = ($l8 === 0);
if ($t50) { break 1; }
do {
do {
$t51 = $l4 + 48; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = ((ord($__astroPHP_M[$t51])) !== 255);
if ($t52) { break 1; }
$t53 = $l4 + 44; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = unpack('V', $__astroPHP_M, $t53)[1];
if ($t54) { break 3; }
$t55 = f965($l13, $l12);
$l8 = $t55;
break 2;
} while (false);
$t56 = f966($l13, $l12);
$l8 = $t56;
} while (false);
f306(($l1 + 320) & 0xFFFFFFFF, $l8);
} while (false);
__copy($__astroPHP_M, $l0, ($l4 + 28) & 0xFFFFFFFF, 36);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f956($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1078340, 49);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f957($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 255);
if ($t1) { break 1; }
$t2 = $l0 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (ord($__astroPHP_M[$t2])) & 64;
if ($t3) { break 1; }
$l3 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 0);
if ($t5) { break 1; }
f2577(($l2 + 24) & 0xFFFFFFFF, $l3);
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = f958(unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
$l1 = $t8;
break 2;
} while (false);
do {
$t9 = $l1 + 32; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l1 = ord($__astroPHP_M[$t9]);
$t10 = ($l1 === 2);
if ($t10) { break 1; }
$t11 = f2564($l1);
$t12 = ($t11 === 0);
if ($t12) { break 3; }
f2577(($l2 + 16) & 0xFFFFFFFF, $l3);
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = f959(unpack('V', $__astroPHP_M, $t13)[1], unpack('V', $__astroPHP_M, $t14)[1]);
$l1 = $t15;
break 2;
} while (false);
f2577(($l2 + 8) & 0xFFFFFFFF, $l3);
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = f960(unpack('V', $__astroPHP_M, $t16)[1], unpack('V', $__astroPHP_M, $t17)[1]);
$l1 = $t18;
} while (false);
f306(($l0 + 320) & 0xFFFFFFFF, $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

