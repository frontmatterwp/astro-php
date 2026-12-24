<?php
namespace AstroPHP\Internal\Generated;
final class C735 {
public static function f735($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 22);
if ($t1) { break 1; }
C149::f149($l1, 22);
} while (false);
do {
$t2 = $l1 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l7 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l1, ($l7 & 0xFFFFFFFF), ((__shru64($l7, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151($l5, $l1);
$t8 = $l5; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l7 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l8 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 296; $t11 = $l8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l7; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
$l6 = (($l8 & 0xFFFFFFFF)) & 255;
$t14 = ($l6 !== 143);
if ($t14) { break 1; }
$t15 = $l1 + 548; $t16 = __shru64($l7, 32); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C151::f151($l5, $l1);
$t17 = $l5; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l7 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l5 + 8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 296; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l1 + 288; $t22 = $l7; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
} while (false);
$l6 = (int)(($l6 === 143));
C541::f541($l5, $l1, 3, $l3, $l6);
$t23 = $l5 + 44; $t24 = 0; if ($t23 < 0 || $t23 + 2 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255);
$t25 = $l5 + 28; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = C542::f542($l1, $l2, $l5, $l3, $l6, 3, 0, ($l5 + 28) & 0xFFFFFFFF);
$l3 = $t27;
do {
$t28 = (($l4 & 255) === 0);
if ($t28) { break 1; }
do {
$t29 = $l3 + 66; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ord($__astroPHP_M[$t29]);
if ($t30) { break 1; }
$t31 = $l3 + 65; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ((ord($__astroPHP_M[$t31])) === 0);
if ($t32) { break 2; }
$t33 = $l3; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l3 + 44; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (unpack('V', $__astroPHP_M, $t34)[1]) + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = C898::f898(unpack('V', $__astroPHP_M, $t33)[1], unpack('V', $__astroPHP_M, $t35)[1]);
$l2 = $t36;
do {
$t37 = $l1 + 328; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l4 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 320; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l4 !== (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t40 = $l1 + 324; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = (((unpack('V', $__astroPHP_M, $t40)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t42 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 328; $t44 = ($l4 + 1) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
$t45 = $l3; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l3 + 44; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = (unpack('V', $__astroPHP_M, $t46)[1]) + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = C899::f899(unpack('V', $__astroPHP_M, $t45)[1], unpack('V', $__astroPHP_M, $t47)[1]);
$l2 = $t48;
do {
$t49 = $l1 + 328; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l4 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l1 + 320; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l4 !== (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t52 = $l1 + 324; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = (((unpack('V', $__astroPHP_M, $t52)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t54 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 328; $t56 = ($l4 + 1) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
} while (false);
$t57 = $l0 + 4; $t58 = $l3; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l0; $t60 = 33; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$__astroPHP_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
