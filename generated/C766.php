<?php
namespace AstroPHP\Internal\Generated;
final class C766 {
public static function f766($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) === 101);
if ($t1) { break 1; }
$l6 = $l4;
$l7 = $l3;
break 2;
} while (false);
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 548; $t4 = __shru64((unpack('P', $__astroPHP_M, $t2)[1]), 32); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151($l5, $l1);
$t5 = $l5; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l11 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l5 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 296; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 288; $t10 = $l11; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
C515::f515($l5, $l1);
$t11 = $l1 + 548; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l8 = unpack('V', $__astroPHP_M, $t11)[1];
do {
do {
$t12 = $l1 + 544; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l9 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l7 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l10 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l10 >= 44);
if ($t15) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l10 = (($l10 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t16 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l10 < (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
$t18 = $l7 + 16; $t19 = $l10; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l6 = $l10;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t20 = $l7;
if ($t20) { break 1; }
$t21 = C1786::f1786($l9, 4, 44);
$l6 = $t21;
} while (false);
$l6 = $l6;
$t22 = ($l6 === 0);
if ($t22) { break 2; }
$t23 = $l6 + 4; $t24 = $l8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l6; $t26 = $l2; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l6 + 12; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l6 + 8; $t30 = $l3; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l6 + 40; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l6 + 16; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l5 + 8; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l6 + 24; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l5 + 16; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l6 + 32; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
do {
$t42 = $l1 + 296; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = (((((unpack('P', $__astroPHP_M, $t42)[1]) & 0xFFFFFFFF)) & 255) === 101);
if ($t43) { break 1; }
$l6 = $l6;
$l7 = 1;
break 2;
} while (false);
$t44 = $l1 + 288; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l4 = ((__shru64((unpack('P', $__astroPHP_M, $t44)[1]), 32)) & 0xFFFFFFFF);
$l3 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t45 = $l1 + 548; $t46 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
C151::f151($l5, $l1);
$t47 = $l5; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l11 = unpack('P', $__astroPHP_M, $t47)[1];
$t48 = $l5 + 8; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l1 + 296; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l1 + 288; $t52 = $l11; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
C515::f515($l5, $l1);
$t53 = $l1 + 548; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l7 = unpack('V', $__astroPHP_M, $t53)[1];
do {
do {
$t54 = $l1 + 544; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l10 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l10 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l4 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l4 + 16; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l8 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l8 >= 44);
if ($t57) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l8 = (($l8 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t58 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ($l8 < (unpack('V', $__astroPHP_M, $t58)[1]));
if ($t59) { break 1; }
$t60 = $l4 + 16; $t61 = $l8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l6 = $l8;
} while (false);
$l4 = $l6;
$l6 = $l4;
do {
$t62 = $l4;
if ($t62) { break 1; }
$t63 = C1786::f1786($l10, 4, 44);
$l6 = $t63;
} while (false);
$l6 = $l6;
$t64 = ($l6 === 0);
if ($t64) { break 3; }
$t65 = $l6 + 4; $t66 = $l7; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l6; $t68 = $l2; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l6 + 12; $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l6 + 8; $t72 = 1; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
$t73 = $l6 + 40; $t74 = 4294967295; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l5; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l6 + 16; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l5 + 8; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l6 + 24; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l5 + 16; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l6 + 32; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l1 + 292; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l4 = unpack('V', $__astroPHP_M, $t84)[1];
$l3 = $l6;
$l6 = $l6;
$l7 = 1;
$t85 = $l1 + 296; if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$t86 = ((ord($__astroPHP_M[$t85])) === 101);
if ($t86) { continue 1; }
break;
}
} while (false);
$t87 = $l0 + 4; $t88 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0; $t90 = $l7; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
