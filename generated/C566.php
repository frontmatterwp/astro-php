<?php
namespace AstroPHP\Internal\Generated;
final class C566 {
public static function f566($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l1 + 68; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 48; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$l4 = (($l2 ^ 4294967295) + $l3) & 0xFFFFFFFF;
$l7 = ((unpack('V', $__astroPHP_M, $t0)[1]) << (32 & 63)) | $l4;
$t3 = $l1 + 64; $t4 = $l7; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1 + 72; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l8 = unpack('P', $__astroPHP_M, $t5)[1];
do {
do {
$t6 = $l1 + 52; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l3 === $l5);
if ($t7) { break 1; }
do {
do {
$t8 = $l3; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) !== 62);
if ($t9) { break 1; }
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t10 = $l1 + 56; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = ($l6 !== $l5);
if ($t12) { break 2; }
$l5 = 137;
break 4;
} while (false);
do {
$t13 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 61);
if ($t14) { break 1; }
$l5 = 130;
break 4;
} while (false);
$t15 = $l1 + 56; $t16 = ($l3 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l5 = 106;
break 3;
} while (false);
do {
do {
$t17 = $l6; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) !== 62);
if ($t18) { break 1; }
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t19 = $l1 + 56; $t20 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = ($l6 !== $l5);
if ($t21) { break 2; }
$l5 = 138;
break 4;
} while (false);
do {
$t22 = $l6; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) === 61);
if ($t23) { break 1; }
$l5 = 137;
break 4;
} while (false);
$t24 = $l1 + 56; $t25 = ($l3 + 2) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l5 = 140;
break 3;
} while (false);
$l5 = 138;
$t26 = $l6; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) !== 61);
if ($t27) { break 2; }
$t28 = $l1 + 56; $t29 = ($l3 + 3) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l5 = 139;
break 2;
} while (false);
$l5 = 130;
} while (false);
$l3 = $l5;
$t30 = $l1 + 208; $t31 = $l3; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$l8 = ($l3 | ($l8 & -256)) & -17;
$t32 = $l1 + 72; $t33 = $l8; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l0 + 8; $t35 = $l8; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l1 + 56; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l7 = (((((unpack('V', $__astroPHP_M, $t36)[1]) - $l2) & 0xFFFFFFFF)) << (32 & 63)) | ($l7 & 4294967295);
$t37 = $l1 + 64; $t38 = $l7; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l0; $t40 = $l7; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
do {
$t41 = $l1 + 200; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l3 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l1 + 184; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l2 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l3 >= $l2);
if ($t43) { break 1; }
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l0 = ((($l2 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t44 = $l1 + 180; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l3 = ((($l3 + (unpack('V', $__astroPHP_M, $t44)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t45 = $l3; $t46 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = (($l3 + 5) & 0xFFFFFFFF); $t48 = 0; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$l5 = ($l0 + 4294967280) & 0xFFFFFFFF;
$l0 = $l5;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t49 = $l5;
if ($t49) { continue 1; }
break;
}
$t50 = $l1 + 200; $t51 = $l2; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$t52 = $l1 + 72; $t53 = 0; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 64; $t55 = 0; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l1 + 204; $t57 = 0; if ($t56 < 0 || $t56 + 2 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
