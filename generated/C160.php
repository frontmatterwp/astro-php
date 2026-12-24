<?php
namespace AstroPHP\Internal\Generated;
final class C160 {
public static function f160($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = ($l4 + 4294967189) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 4; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
$t3 = ($l4 === 27);
if ($t3) { break 2; }
break 3;
} while (false);
C790::f790(($l2 + 32) & 0xFFFFFFFF, $l1, 0);
$t4 = $l2 + 32; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l1 = ord($__astroPHP_M[$t4]);
$t5 = $l2 + 36; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
break 4;
} while (false);
$t6 = $l1 + 72; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 72; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 64; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 64; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 92; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 206; if ($t15 < 0 || $t15 + 2 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 100; $t17 = (ord($__astroPHP_M[$t15]) | (ord($__astroPHP_M[$t15 + 1]) << 8)); if ($t16 < 0 || $t16 + 2 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255);
$t18 = $l1 + 36; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 96; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 160; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 84; $t23 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 80; $t25 = ($l4) ? 2147483649 : 2147483648; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l2 + 64) & 0xFFFFFFFF);
$t26 = $l2 + 56; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) + 4294967189) & 0xFFFFFFFF;
if ($t27 === 0) { break 2; } elseif ($t27 === 1) { break 1; } elseif ($t27 === 2) { break 1; } elseif ($t27 === 3) { break 2; } else { break 1; }
} while (false);
C558::f558(($l2 + 64) & 0xFFFFFFFF, $l1, 1, 0);
do {
do {
do {
do {
do {
$t28 = $l1 + 296; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) !== 108);
if ($t29) { break 1; }
$t30 = C225::f225($l1);
$t31 = $t30;
if ($t31) { break 2; }
} while (false);
do {
$t32 = $l2 + 80; if ($t32 < 0 || $t32 + 2 > $__astroPHP_N) __oob($t32);
$t33 = ((((ord($__astroPHP_M[$t32]) | (ord($__astroPHP_M[$t32 + 1]) << 8))) & 61407) === 0);
if ($t33) { break 1; }
C405::f405($l1, ($l2 + 64) & 0xFFFFFFFF, 32, 1);
} while (false);
do {
$t34 = $l1 + 296; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = ((ord($__astroPHP_M[$t34])) !== 41);
if ($t35) { break 1; }
$t36 = C240::f240($l1);
$t37 = $t36;
if ($t37) { break 4; }
} while (false);
do {
$t38 = $l1 + 296; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = ((ord($__astroPHP_M[$t38])) !== 44);
if ($t39) { break 1; }
$t40 = C240::f240($l1);
$t41 = $t40;
if ($t41) { break 3; }
} while (false);
C801::f801(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, ($l2 + 64) & 0xFFFFFFFF);
$t42 = $l2 + 24; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$l1 = ord($__astroPHP_M[$t42]);
$t43 = $l2 + 28; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
break 6;
} while (false);
do {
$t44 = $l2 + 80; if ($t44 < 0 || $t44 + 2 > $__astroPHP_N) __oob($t44);
$t45 = ((((ord($__astroPHP_M[$t44]) | (ord($__astroPHP_M[$t44 + 1]) << 8))) & 61407) === 0);
if ($t45) { break 1; }
C411::f411($l1, ($l2 + 64) & 0xFFFFFFFF, 32, 1);
} while (false);
$t46 = C645::f645($l1, $l3, ($l2 + 64) & 0xFFFFFFFF);
$l3 = $t46;
$l1 = 0;
break 3;
} while (false);
C802::f802(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, 2);
$t47 = $l2 + 20; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l3 = unpack('V', $__astroPHP_M, $t47)[1];
$l1 = 4;
break 2;
} while (false);
C802::f802(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 1);
$t48 = $l2 + 12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l3 = unpack('V', $__astroPHP_M, $t48)[1];
$l1 = 4;
} while (false);
$l1 = $l1;
$l3 = $l3;
break 2;
} while (false);
C790::f790(($l2 + 40) & 0xFFFFFFFF, $l1, 1);
$t49 = $l2 + 40; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$l1 = ord($__astroPHP_M[$t49]);
$t50 = $l2 + 44; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l3 = unpack('V', $__astroPHP_M, $t50)[1];
} while (false);
$t51 = $l0; $t52 = $l1; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l0 + 4; $t54 = $l3; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
