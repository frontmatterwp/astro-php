<?php
namespace AstroPHP\Internal\Generated;
final class C868 {
public static function f868($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = (($l7 & 255) === 10);
if ($t2) { break 1; }
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = (($l7 & 255) === 87);
if ($t4) { break 3; }
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 3; }
$l4 = 255;
$t6 = (($l7 & 255) !== 87);
if ($t6) { break 3; }
break 6;
} while (false);
$t7 = $l3;
if ($t7) { break 3; }
$l4 = 255;
break 5;
} while (false);
$t8 = $l1 + 72; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l5 + 24; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l1 + 64; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l5 + 16; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 56; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l5 + 44; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 206; if ($t17 < 0 || $t17 + 2 > $__astroPHP_N) __oob($t17);
$t18 = $l5 + 52; $t19 = (ord($__astroPHP_M[$t17]) | (ord($__astroPHP_M[$t17 + 1]) << 8)); if ($t18 < 0 || $t18 + 2 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255);
$t20 = $l1 + 36; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l5 + 48; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 160; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l4 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l5 + 36; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l5 + 32; $t27 = ($l4) ? 2147483649 : 2147483648; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C151::f151($l5, $l1);
C207::f207($l1, ($l5 + 16) & 0xFFFFFFFF);
do {
$t28 = $l5 + 8; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) !== 109);
if ($t29) { break 1; }
$l4 = 255;
break 5;
} while (false);
$l4 = 255;
$t30 = $l2;
if ($t30) { break 4; }
} while (false);
do {
$t31 = $l1 + 296; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = C617::f617(ord($__astroPHP_M[$t31]));
$t33 = $t32;
if ($t33) { break 1; }
$l4 = 255;
break 4;
} while (false);
$l4 = 255;
$t34 = C240::f240($l1);
$t35 = ($t34 === 0);
if ($t35) { break 3; }
break 2;
} while (false);
$l4 = 255;
$t36 = C242::f242($l1);
$t37 = ($t36 === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l1 + 548; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l3 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = C870::f870($l7);
$l7 = $t39;
$l4 = $l7;
do {
$t40 = (($l7 & 255) !== 255);
if ($t40) { break 1; }
C138::f138($l1);
$l4 = 0;
} while (false);
$t41 = $l0 + 4; $t42 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l4 = $l4;
} while (false);
$t45 = $l0 + 8; $t46 = $l4; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
