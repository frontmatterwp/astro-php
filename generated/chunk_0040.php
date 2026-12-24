<?php
namespace AstroPHP\Internal\Generated;
function f1139($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l6 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 16; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 72; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 68; $t7 = ($l6 + 12) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l6 + 20) & 0xFFFFFFFF, 1048748, ($l6 + 68) & 0xFFFFFFFF);
$t8 = f2632(($l6 + 20) & 0xFFFFFFFF);
$l1 = $t8;
$t9 = $l6 + 24; $t10 = 14; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 20; $t12 = ($l6 + 12) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
f743(($l6 + 68) & 0xFFFFFFFF, 1058554, ($l6 + 20) & 0xFFFFFFFF);
f2779(($l6 + 20) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF, $l2, $l3);
f393(($l6 + 44) & 0xFFFFFFFF, $l4, $l5, 1068984, 30);
$t13 = f440($l1, ($l6 + 20) & 0xFFFFFFFF);
$l1 = $t13;
$__astroPHP_G0 = ($l6 + 80) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1140($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
f337($l1);
f878(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
f285($l2, $l1, 4);
$t3 = $l1 + 548; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l7 = ord($__astroPHP_M[$t5]);
do {
do {
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l8 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l9 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l1 < 28);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t10 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ($l1 < (unpack('V', $__astroPHP_M, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l9 + 16; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l8, 4, 28);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 24; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 16; $t19 = $l7; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$t22 = $l1 + 4; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; $t25 = $l10; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 20; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 16; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1141($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f346(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
f337($l1);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l3 = ord($__astroPHP_M[$t1]);
$t2 = ($l3 === 101);
if ($t2) { break 1; }
$t3 = ($l3 === 110);
if ($t3) { break 1; }
$t4 = $l1 + 553; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
f1061($l2, $l1, ($l4 & 0xFFFFFFFF), (ord($__astroPHP_M[$t4])) >> (7 & 31));
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = ord($__astroPHP_M[$t6]);
f376(($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
f1132(($l2 + 8) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l3 = ord($__astroPHP_M[$t8]);
} while (false);
$t9 = $l0 + 4; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1142($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f337($l1);
$l4 = 255;
$l5 = 0;
do {
$t1 = f334($l1, 134);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = f791($l1);
$t4 = $t3;
if ($t4) { break 1; }
$t5 = $l1 + 553; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l6 = ord($__astroPHP_M[$t5]);
$t6 = $l1 + 553; $t7 = $l6 | 1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
f830(($l2 + 8) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l4 = ord($__astroPHP_M[$t9]);
$t10 = $l1 + 553; $t11 = $l6; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
f807($l1);
} while (false);
do {
$t12 = $l1 + 553; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (ord($__astroPHP_M[$t12])) & 8;
if ($t13) { break 1; }
f2788($l2, $l3, 6);
$t14 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f1143(unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t15)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t16);
} while (false);
$t17 = $l1 + 548; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
do {
do {
$t18 = $l1 + 544; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l8 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l8 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l6 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l6 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l1 < 20);
if ($t21) { break 1; }
$l1 = (($l1 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t22 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l1 < (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
$t24 = $l6 + 16; $t25 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 2;
} while (false);
$t26 = f2853($l8, 4, 20);
$l1 = $t26;
$t27 = $l1;
if ($t27) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l1 + 16; $t29 = 4294967295; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 12; $t31 = $l5; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 8; $t33 = $l4; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l1 + 4; $t35 = $l7; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1; $t37 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 4; $t39 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = 12; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1143($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1078231, 4, 1078235, 61);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1144($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l8 = unpack('P', $__astroPHP_M, $t0)[1];
f337($l1);
f878(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
f287(($l2 + 16) & 0xFFFFFFFF, $l1, 109, 132);
$t3 = $l1 + 548; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l6 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l7 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l1 < 40);
if ($t7) { break 1; }
$l1 = (($l1 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l1 < (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l7 + 16; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$t12 = f2853($l6, 4, 40);
$l1 = $t12;
$t13 = $l1;
if ($t13) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l1 + 8; $t15 = $l4; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1; $t19 = $l8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 16; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l2 + 24; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 24; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 32; $t27 = 4294967295; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l1 + 12; $t29 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 13; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1145($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l7 = unpack('P', $__astroPHP_M, $t0)[1];
f337($l1);
do {
do {
$t1 = f791($l1);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
f876(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l8 = unpack('P', $__astroPHP_M, $t4)[1];
} while (false);
f807($l1);
$t5 = $l1 + 548; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l6 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l1 < 36);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t10 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ($l1 < (unpack('V', $__astroPHP_M, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l6 + 16; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l5, 4, 36);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 16; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 8; $t19 = $l8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 4; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 20; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 20; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l2 + 28; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 28; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 32; $t31 = 4294967295; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 4; $t33 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 2; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1146($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l2 = unpack('P', $__astroPHP_M, $t0)[1];
f337($l1);
f807($l1);
$t1 = $l1 + 548; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l5 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l1 < 12);
if ($t5) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t6 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l1 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l5 + 16; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l4, 4, 12);
$l1 = $t10;
$t11 = $l1;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1 + 8; $t13 = 4294967295; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 4; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 4; $t19 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = 3; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1147($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
f337($l1);
f285(($l2 + 8) & 0xFFFFFFFF, $l1, 3);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
f283($l1, 37);
f878($l2, $l1);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = ord($__astroPHP_M[$t4]);
f352($l1, 134);
$t5 = $l1 + 548; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l8 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l9 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l1 < 28);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t10 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ($l1 < (unpack('V', $__astroPHP_M, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l9 + 16; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l8, 4, 28);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 24; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 16; $t19 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$t22 = $l1 + 4; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; $t25 = $l10; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 20; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 4; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1148($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
f838(($l3 + 28) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) === 18);
if ($t2) { break 1; }
f914(($l3 + 44) & 0xFFFFFFFF, $l1, 0, 0);
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 9);
if ($t4) { break 1; }
f257(($l3 + 16) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l3 + 16; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l2 = ord($__astroPHP_M[$t6]);
break 3;
} while (false);
f1002(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l2, ($l3 + 44) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$l2 = 34;
break 2;
} while (false);
$t8 = $l1 + 288; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
f1058($l3, $l1, ((unpack('P', $__astroPHP_M, $t8)[1]) & 0xFFFFFFFF), ($l3 + 28) & 0xFFFFFFFF);
$t9 = $l3 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l2 = ord($__astroPHP_M[$t10]);
} while (false);
$t11 = $l0 + 4; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1149($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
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
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
$t1 = ($l1 + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 2; } else { break 1; }
} while (false);
$t2 = ($l1 + 4294967230) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } else { break 9; }
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (unpack('V', $__astroPHP_M, $t3)[1]) + 68; $t5 = 1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
return;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l0 = ord($__astroPHP_M[$t7]);
$t8 = ($l0 === 11);
if ($t8) { break 3; }
do {
$t9 = ($l0 === 19);
if ($t9) { break 1; }
$t10 = ($l0 !== 64);
if ($t10) { break 8; }
} while (false);
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (unpack('V', $__astroPHP_M, $t11)[1]) + 68; $t13 = 1; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
return;
} while (false);
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l0 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) + 4294967264) & 0xFFFFFFFF;
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 4; } else { break 6; }
} while (false);
$t17 = $l0 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l0 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l0 + 28; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = f2563(ord($__astroPHP_M[$t18]));
$t20 = ($t19 === 0);
if ($t20) { break 5; }
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l1 === 0);
if ($t22) { break 5; }
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l0 = ((($l1) ? (unpack('V', $__astroPHP_M, $t23)[1]) : 0) + 20) & 0xFFFFFFFF;
$t24 = $l0; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) === 255);
if ($t25) { break 5; }
f909($l0);
return;
} while (false);
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (unpack('V', $__astroPHP_M, $t26)[1]) + 34; $t28 = 1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
return;
} while (false);
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = (unpack('V', $__astroPHP_M, $t29)[1]) + 28; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = f2563(ord($__astroPHP_M[$t30]));
$t32 = $t31;
if ($t32) { break 2; }
break 3;
} while (false);
$t33 = $l0 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (unpack('V', $__astroPHP_M, $t33)[1]) + 68; $t35 = 1; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
return;
} while (false);
$t36 = $l0 + 12; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l0 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l0 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l1 === 0);
if ($t38) { break 1; }
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l0 = ((($l1) ? (unpack('V', $__astroPHP_M, $t39)[1]) : 0) + 20) & 0xFFFFFFFF;
$t40 = $l0; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$t41 = ((ord($__astroPHP_M[$t40])) === 255);
if ($t41) { break 1; }
f909($l0);
return;
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1150($l0, $l1) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l2 = ($__astroPHP_G0 - 320) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 28; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 20; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 32; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 48; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 44; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 36; $t12 = 4; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$l4 = 0;
do {
$t13 = $l1 + 553; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l3 = __s8_32(ord($__astroPHP_M[$t13]));
$l5 = (int)((__s32($l3) > __s32(4294967295)));
$t14 = $l5;
if ($t14) { break 1; }
$l4 = 0;
$t15 = $l1 + 540; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f2791(unpack('V', $__astroPHP_M, $t15)[1]);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l4 = (int)((($l3 & 4) === 0));
} while (false);
$l6 = ($l1 + 224) & 0xFFFFFFFF;
$l7 = ((($l2 + 224) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l8 = ((($l2 + 144) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l9 = ((($l2 + 112) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l10 = ((($l2 + 224) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l11 = ((($l2 + 144) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l12 = 4;
$l13 = 0;
$l14 = 1;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l3 = ord($__astroPHP_M[$t18]);
$t19 = ($l3 < 2);
if ($t19) { break 1; }
$t20 = $l1 + 312; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = unpack('V', $__astroPHP_M, $t20)[1];
if ($t21) { break 1; }
$t22 = $l5 & ((int)(($l3 === 132)));
if ($t22) { break 1; }
do {
do {
do {
$t23 = (($l4 & 1) === 0);
if ($t23) { break 1; }
$t24 = $l1 + 536; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) !== 1);
if ($t25) { break 2; }
$t26 = $l1 + 553; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 553; $t28 = (ord($__astroPHP_M[$t26])) | 4; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
} while (false);
$l4 = 0;
$l15 = 4294967295;
break 2;
} while (false);
$t29 = $l1 + 284; $t30 = 0; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l2 + 40; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l16 = unpack('V', $__astroPHP_M, $t31)[1];
f346(($l2 + 224) & 0xFFFFFFFF, $l1);
$t32 = $l2 + 232; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l11 + 8; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l2 + 224; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l11; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l2 + 240; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l15 = unpack('V', $__astroPHP_M, $t38)[1];
__copy($__astroPHP_M, ($l2 + 52) & 0xFFFFFFFF, $l10, 60);
$t39 = $l2 + 144; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l2 + 112; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l2 + 152; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l2 + 120; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l2 + 160; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l2 + 128; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l2 + 168; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l2 + 136; $t50 = unpack('V', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l4 = 1;
} while (false);
f285(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t51 = $l2 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l3 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l17 = ord($__astroPHP_M[$t52]);
do {
$t53 = ($l15 === 4294967295);
if ($t53) { break 1; }
$t54 = $l2 + 160; $t55 = $l15; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l9 + 8; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l2 + 152; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l9; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l2 + 144; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
__copy($__astroPHP_M, $l8, ($l2 + 52) & 0xFFFFFFFF, 60);
do {
$t62 = $l1 + 284; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ord($__astroPHP_M[$t62]);
if ($t63) { break 1; }
f376(($l2 + 144) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__astroPHP_M, $l7, ($l2 + 144) & 0xFFFFFFFF, 80);
do {
$t64 = $l1 + 232; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l15 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l1 + 224; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ($l15 !== (unpack('V', $__astroPHP_M, $t65)[1]));
if ($t66) { break 1; }
f1151($l6);
} while (false);
$t67 = $l1 + 228; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l18 = ((unpack('V', $__astroPHP_M, $t67)[1]) + (__mul32($l15, 96))) & 0xFFFFFFFF;
$t68 = $l18; $t69 = $l16; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
__copy($__astroPHP_M, ($l18 + 4) & 0xFFFFFFFF, ($l2 + 224) & 0xFFFFFFFF, 92);
$t70 = $l1 + 232; $t71 = ($l15 + 1) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = (($l14 & ((int)((($l17 & 255) === 6)))) === 0);
if ($t72) { break 3; }
$t73 = $l3 + 8; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$t74 = ((ord($__astroPHP_M[$t73])) !== 5);
if ($t74) { break 3; }
$t75 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l15 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l3 + 12; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l14 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l14; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = ($l15 !== (unpack('V', $__astroPHP_M, $t77)[1]));
if ($t78) { break 3; }
$t79 = $l1 + 304; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = $l1 + 308; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l14 + 4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
f757($l2, unpack('V', $__astroPHP_M, $t79)[1], unpack('V', $__astroPHP_M, $t80)[1], ($l15 + 1) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t81)[1]) + 4294967295) & 0xFFFFFFFF, 1066008);
$t82 = $l2 + 4; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l17 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l15 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l3 + 4; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l14 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l3; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l18 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l3 + 12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
f1152(($l2 + 224) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t86)[1]);
do {
$t87 = $l2 + 28; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = ($l13 !== (unpack('V', $__astroPHP_M, $t87)[1]));
if ($t88) { break 1; }
$t89 = f1153(($l2 + 20) & 0xFFFFFFFF, $l13, 1);
$t90 = (($t89 & 255) !== 2);
if ($t90) { break 3; }
$t91 = $l2 + 20; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l12 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l2 + 24; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l13 = unpack('V', $__astroPHP_M, $t92)[1];
} while (false);
$l3 = ($l12 + (__mul32($l13, 52))) & 0xFFFFFFFF;
$t93 = $l3 + 4; $t94 = $l14; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3; $t96 = $l18; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 224; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l3 + 8; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l2 + 232; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l3 + 16; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l2 + 240; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l3 + 24; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l2 + 248; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l3 + 32; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l3 + 48; $t110 = 4294967295; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 44; $t112 = $l17; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 40; $t114 = $l15; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$l14 = 1;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t115 = $l2 + 24; $t116 = $l13; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
continue 4;
} while (false);
$t117 = $l2 + 28; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$t118 = $l0 + 8; $t119 = unpack('P', $__astroPHP_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$t120 = $l2 + 20; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
$t121 = $l0; $t122 = unpack('P', $__astroPHP_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
__st64($__astroPHP_M, $t121, $t122);
$t123 = $l2 + 36; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l0 + 16; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l2 + 44; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l0 + 24; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
$__astroPHP_G0 = ($l2 + 320) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f286(($l2 + 36) & 0xFFFFFFFF, $l17, $l3);
$l14 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1151($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroPHP_M, $t0)[1], 1, 16, 96);
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f2937($l0, unpack('V', $__astroPHP_M, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1152($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 28; $t2 = ord($__astroPHP_M[$t0]); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$t3 = $l1 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 24; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 16; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 20; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 20; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1153($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 41297762);
if ($t2) { break 1; }
$l3 = __mul32($l2, 52);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f2664(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], 4, __mul32($l4, 52), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1154($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1079433, 74);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1079507, 41);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1155($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1079858, 80);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1079507, 41);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1156($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = 1;
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 5; } elseif ($t1 === 3) { break 2; } else { break 1; }
} while (false);
$t2 = ($l3 === 27);
if ($t2) { break 5; }
$t3 = ($l3 !== 49);
if ($t3) { break 4; }
f346($l1, $l0);
f337($l0);
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 27);
if ($t5) { break 2; }
break 3;
} while (false);
f346($l1, $l0);
f337($l0);
$t6 = $l0 + 296; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = ord($__astroPHP_M[$t6]);
$t7 = ($l3 === 102);
if ($t7) { break 1; }
$t8 = ($l3 === 133);
if ($t8) { break 1; }
$t9 = f1193($l0);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
do {
$t11 = $l0 + 296; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l3 = ((ord($__astroPHP_M[$t11])) + 4294967197) & 0xFFFFFFFF;
$t12 = ($l3 > 27);
if ($t12) { break 1; }
$t13 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 134217747;
if ($t13) { break 2; }
} while (false);
$t14 = f334($l0, 133);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
$t16 = $l0 + 296; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 148);
if ($t17) { break 2; }
} while (false);
f348($l0, $l1);
break 3;
} while (false);
f348($l0, $l1);
} while (false);
$l2 = 0;
} while (false);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1157($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f420(($l2 + 8) & 0xFFFFFFFF, $l1, 119);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1158($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = f334($l1, 49);
$l4 = $t1;
$t2 = f334($l1, 27);
$l5 = $t2;
f977(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 553; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l7 = ord($__astroPHP_M[$t4]);
$t5 = $l1 + 553; $t6 = $l7 & 223; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
f980(($l2 + 28) & 0xFFFFFFFF, $l1, 3, 3);
$t7 = $l1 + 553; $t8 = $l7; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$t9 = $l2 + 56; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 288; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = unpack('V', $__astroPHP_M, $t10)[1];
f1167(($l2 + 8) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 76; $t12 = 4294967295; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 60; $t14 = $l8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 72; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 68; $t20 = ord($__astroPHP_M[$t18]); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l1 + 548; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 64; $t23 = $l8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
do {
do {
do {
$t24 = $l5;
if ($t24) { break 1; }
$t25 = $l1 + 544; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l5 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = f1200(($l2 + 28) & 0xFFFFFFFF, $l5);
$l9 = $t26;
$t27 = f1214(($l2 + 60) & 0xFFFFFFFF, $l5);
$l10 = $t27;
do {
do {
$t28 = $l5 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l4 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l1 < 32);
if ($t30) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t31 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l1 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
$t33 = $l4 + 16; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
break 2;
} while (false);
$t35 = f2853($l5, 4, 32);
$l1 = $t35;
$t36 = ($l1 === 0);
if ($t36) { break 3; }
} while (false);
$t37 = $l1 + 24; $t38 = 4294967295; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l1 + 20; $t40 = $l10; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 16; $t42 = $l7; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 12; $t44 = $l9; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 8; $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 4; $t48 = $l8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1; $t50 = $l3; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l3 = 17;
break 3;
} while (false);
do {
$t51 = $l2 + 28; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ((unpack('V', $__astroPHP_M, $t51)[1]) === 0);
if ($t52) { break 1; }
$t53 = $l2 + 32; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 36; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = f1043(unpack('V', $__astroPHP_M, $t53)[1], unpack('V', $__astroPHP_M, $t54)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t55);
} while (false);
$t56 = $l1 + 544; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l9 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = f1214(($l2 + 60) & 0xFFFFFFFF, $l9);
$l10 = $t57;
do {
do {
$t58 = $l9 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l5 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l5 + 16; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l1 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l1 < 32);
if ($t60) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t61 = $l5; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ($l1 < (unpack('V', $__astroPHP_M, $t61)[1]));
if ($t62) { break 1; }
$t63 = $l5 + 16; $t64 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
break 2;
} while (false);
$t65 = f2853($l9, 4, 32);
$l1 = $t65;
$t66 = ($l1 === 0);
if ($t66) { break 2; }
} while (false);
$t67 = $l1 + 28; $t68 = $l4; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l1 + 20; $t70 = 4294967295; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l1 + 16; $t72 = $l10; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 12; $t74 = $l7; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1 + 8; $t76 = $l6; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 4; $t78 = $l8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l1; $t80 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$l3 = 16;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = $l0 + 4; $t82 = $l1; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0; $t84 = $l3; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

