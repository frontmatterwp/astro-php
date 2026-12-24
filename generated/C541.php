<?php
namespace AstroPHP\Internal\Generated;
final class C541 {
public static function f541($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l8 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l6 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t2) { break 1; }
$t3 = C212::f212($l6);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
} while (false);
$l7 = $l6 & 255;
$t5 = ($l7 === 5);
if ($t5) { break 1; }
$t6 = ($l7 === 88);
if ($t6) { break 1; }
$t7 = (($l2 & 255) === 3);
if ($t7) { break 2; }
break 5;
} while (false);
$t8 = $l1 + 553; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l7 = ord($__astroPHP_M[$t8]);
$t9 = (($l2 & 255) === 4);
if ($t9) { break 2; }
$l2 = $l7;
break 3;
} while (false);
do {
$t10 = (($l6 & 255) !== 110);
if ($t10) { break 1; }
$t11 = C895::f895(($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF));
$l2 = $t11;
do {
$t12 = $l1 + 328; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 320; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l6 !== (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t15 = $l1 + 324; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (((unpack('V', $__astroPHP_M, $t15)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 328; $t19 = ($l6 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 4;
} while (false);
$t20 = C212::f212($l6);
$l2 = $t20;
$t21 = (($l6 & 255) === 4);
if ($t21) { break 3; }
$t22 = ($l2 === 0);
if ($t22) { break 3; }
C149::f149($l1, 4);
break 3;
} while (false);
$l2 = ((($l4) ? 2 : 0) | (($l3) ? 4 : 0)) | ($l7 & 4294967289);
} while (false);
C495::f495($l1, $l6, $l2, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF));
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l8 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 296; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
C468::f468(($l5 + 8) & 0xFFFFFFFF, $l1, $l8, unpack('P', $__astroPHP_M, $t24)[1]);
$t25 = $l5 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l6 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l5 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 292; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 548; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C151::f151(($l5 + 16) & 0xFFFFFFFF, $l1);
$t30 = $l5 + 16; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$l9 = unpack('P', $__astroPHP_M, $t30)[1];
$t31 = $l5 + 24; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 296; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l1 + 288; $t35 = $l9; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = C249::f249($l2, $l6);
$l1 = $t36;
$t37 = $l0 + 20; $t38 = 4294967295; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l0 + 16; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 12; $t42 = $l6; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 8; $t44 = $l2; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0 + 4; $t46 = __shru64($l8, 32); if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = $l8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
$t49 = $l0 + 8; $t50 = 0; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
