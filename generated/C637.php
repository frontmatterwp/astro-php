<?php
namespace AstroPHP\Internal\Generated;
final class C637 {
public static function f637($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 42; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
C974::f974(($l2 + 16) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t2 = $l2 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l2 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
do {
$t7 = $l1 + 43; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ord($__astroPHP_M[$t7]);
if ($t8) { break 1; }
$t9 = ($l6 !== 11);
if ($t9) { break 2; }
$t10 = $l3; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = (($l3 + 3) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = (((int)(((((unpack('P', $__astroPHP_M, $t10)[1]) ^ 7166760226508402531) | ((unpack('P', $__astroPHP_M, $t11)[1]) ^ 8245937413259687027)) === 0))) === 0);
if ($t12) { break 2; }
do {
$t13 = $l1 + 41; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) < 2);
if ($t14) { break 1; }
$t15 = C638::f638($l5, $l4);
$l6 = $t15;
do {
$t16 = $l0 + 328; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l0 + 320; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l3 !== (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t19 = $l0 + 324; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (((unpack('V', $__astroPHP_M, $t19)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 328; $t23 = ($l3 + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
do {
$t24 = $l1 + 32; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (unpack('V', $__astroPHP_M, $t24)[1]) + 66; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) !== 1);
if ($t26) { break 1; }
$t27 = C639::f639($l5, $l4);
$l6 = $t27;
do {
$t28 = $l0 + 328; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 320; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l3 !== (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t31 = $l0 + 324; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = (((unpack('V', $__astroPHP_M, $t31)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 328; $t35 = ($l3 + 1) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
$t36 = $l1 + 32; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = (unpack('V', $__astroPHP_M, $t36)[1]) + 65; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) !== 1);
if ($t38) { break 2; }
$t39 = C640::f640($l5, $l4);
$l6 = $t39;
do {
$t40 = $l0 + 328; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l0 + 320; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ($l3 !== (unpack('V', $__astroPHP_M, $t41)[1]));
if ($t42) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t43 = $l0 + 324; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = (((unpack('V', $__astroPHP_M, $t43)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t45 = $l6; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 328; $t47 = ($l3 + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
break 2;
} while (false);
$t48 = ($l6 !== 9);
if ($t48) { break 1; }
$t49 = $l3; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = (($l3 + 8) & 0xFFFFFFFF); if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$t51 = (((int)(((((unpack('P', $__astroPHP_M, $t49)[1]) ^ 8104637026473570928) | ((ord($__astroPHP_M[$t50])) ^ 101)) === 0))) === 0);
if ($t51) { break 1; }
$t52 = $l0 + 553; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = (ord($__astroPHP_M[$t52])) & 64;
if ($t53) { break 1; }
$t54 = C641::f641($l5, $l4);
$l6 = $t54;
do {
$t55 = $l0 + 328; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l3 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l0 + 320; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ($l3 !== (unpack('V', $__astroPHP_M, $t56)[1]));
if ($t57) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t58 = $l0 + 324; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = (((unpack('V', $__astroPHP_M, $t58)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t60 = $l6; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 328; $t62 = ($l3 + 1) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
} while (false);
do {
$t63 = $l0 + 553; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$t64 = (((ord($__astroPHP_M[$t63])) & 64) === 0);
if ($t64) { break 1; }
$t65 = $l1 + 32; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = (unpack('V', $__astroPHP_M, $t65)[1]) + 52; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l1 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l1 === 0);
if ($t67) { break 1; }
$t68 = $l1; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
C1743::f1743(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t68)[1]);
$t69 = $l2 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l2 + 12; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = C642::f642(unpack('V', $__astroPHP_M, $t69)[1], unpack('V', $__astroPHP_M, $t70)[1]);
$l3 = $t71;
do {
$t72 = $l0 + 328; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l1 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l0 + 320; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = ($l1 !== (unpack('V', $__astroPHP_M, $t73)[1]));
if ($t74) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t75 = $l0 + 324; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = (((unpack('V', $__astroPHP_M, $t75)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t77 = $l3; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0 + 328; $t79 = ($l1 + 1) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
