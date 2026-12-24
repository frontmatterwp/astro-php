<?php
namespace AstroPHP\Internal\Generated;
final class C786 {
public static function f786($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l1 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = C617::f617(ord($__astroPHP_M[$t0]));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
C558::f558(($l1 + 16) & 0xFFFFFFFF, $l0, 0, 0);
} while (false);
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l8 = unpack('P', $__astroPHP_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l2 = ((unpack('P', $__astroPHP_M, $t4)[1]) & 0xFFFFFFFF);
$t5 = (((($l2 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t5) { break 1; }
$t6 = C212::f212($l2);
$l3 = $t6;
$t7 = (($l2 & 255) === 31);
if ($t7) { break 2; }
$t8 = ($l3 === 0);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = (($l2 & 255) !== 31);
if ($t9) { break 2; }
} while (false);
do {
$t10 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t10) { break 1; }
$t11 = $l0 + 298; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (((ord($__astroPHP_M[$t11])) & 1) === 0);
if ($t12) { break 1; }
C150::f150($l0, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF));
} while (false);
$t13 = $l0 + 292; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 548; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t16 = $l1 + 16; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l8 = unpack('P', $__astroPHP_M, $t16)[1];
$t17 = $l1 + 24; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 296; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0 + 288; $t21 = $l8; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$l2 = 1;
break 2;
} while (false);
do {
$t22 = (($l2 & 254) !== 108);
if ($t22) { break 1; }
$t23 = $l0 + 328; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l0 + 160; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l4 = unpack('V', $__astroPHP_M, $t24)[1];
do {
do {
do {
do {
$t25 = (($l2 & 255) + 4294967188) & 0xFFFFFFFF;
if ($t25 === 0) { break 2; } elseif ($t25 === 1) { break 3; } else { break 1; }
} while (false);
C537::f537(($l1 + 16) & 0xFFFFFFFF, $l0);
do {
do {
$t26 = $l0 + 544; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l5 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l6 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l6 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l7 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l7 >= 28);
if ($t29) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t30 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l7 < (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l6 + 16; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l2 = $l7;
} while (false);
$l6 = $l2;
$l2 = $l6;
do {
$t34 = $l6;
if ($t34) { break 1; }
$t35 = C1786::f1786($l5, 4, 28);
$l2 = $t35;
} while (false);
$l2 = $l2;
$t36 = ($l2 === 0);
if ($t36) { break 6; }
$t37 = $l1 + 40; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l2 + 24; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 32; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l2 + 16; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 24; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l2 + 8; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l1 + 16; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l2; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
break 3;
} while (false);
C714::f714($l1, $l0);
break 2;
} while (false);
C715::f715(($l1 + 8) & 0xFFFFFFFF, $l0);
} while (false);
$t49 = $l0 + 296; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$t50 = ((ord($__astroPHP_M[$t49])) < 2);
if ($t50) { break 1; }
$t51 = $l0 + 312; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = unpack('V', $__astroPHP_M, $t51)[1];
if ($t52) { break 1; }
$l2 = 1;
$t53 = $l0 + 160; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 328; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ((($l4 + $l3) & 0xFFFFFFFF) === (((unpack('V', $__astroPHP_M, $t53)[1]) + (unpack('V', $__astroPHP_M, $t54)[1])) & 0xFFFFFFFF));
if ($t55) { break 2; }
} while (false);
$l2 = 0;
} while (false);
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
