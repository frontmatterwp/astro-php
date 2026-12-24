<?php
namespace AstroPHP\Internal\Generated;
final class C715 {
public static function f715($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$l4 = ($l9 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 109);
if ($t2) { break 1; }
C149::f149($l1, 109);
} while (false);
$t3 = $l1 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l9 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 296; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 288; $t11 = $l9; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
C196::f196(($l2 + 44) & 0xFFFFFFFF, $l1, 132, $l4, $l3);
$t12 = $l2 + 76; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 32; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 68; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l9 = unpack('P', $__astroPHP_M, $t15)[1];
$t16 = $l2 + 24; $t17 = $l9; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l2 + 60; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 16; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
do {
do {
do {
$l5 = ($l9 & 0xFFFFFFFF);
$t21 = (((($l5 + 4294967295) & 0xFFFFFFFF) & 255) < 254);
if ($t21) { break 1; }
do {
$t22 = $l1 + 296; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) === 132);
if ($t23) { break 1; }
C149::f149($l1, 132);
} while (false);
$t24 = $l1 + 292; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 548; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C151::f151(($l2 + 80) & 0xFFFFFFFF, $l1);
$t27 = $l2 + 80; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l9 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = $l2 + 88; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 296; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l1 + 288; $t32 = $l9; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l1 + 544; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l3 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 548; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l6 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l2 + 69; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l2 + 80; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l2 + 76; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l2 + 87; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l1 = 0;
do {
$t41 = (($l5 & 255) === 255);
if ($t41) { break 1; }
do {
do {
$t42 = $l3 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l7 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l7 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l8 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l8 >= 20);
if ($t44) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t45 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l8 < (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l7 + 16; $t48 = $l8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l1 = $l8;
} while (false);
$t49 = $l2 + 16; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l9 = unpack('P', $__astroPHP_M, $t49)[1];
$l7 = $l1;
$l1 = $l7;
do {
$t50 = $l7;
if ($t50) { break 1; }
$t51 = C1786::f1786($l3, 4, 20);
$l1 = $t51;
} while (false);
$l1 = $l1;
$t52 = ($l1 === 0);
if ($t52) { break 4; }
$t53 = $l1; $t54 = $l9; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l1 + 8; $t56 = $l5; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255);
$t57 = $l2 + 80; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 9; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l2 + 87; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 16; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l1 = $l1;
} while (false);
$l7 = $l1;
do {
do {
$t63 = $l3 + 8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l5 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l5 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l8 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l8 >= 32);
if ($t65) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t66 = $l5; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ($l8 < (unpack('V', $__astroPHP_M, $t66)[1]));
if ($t67) { break 1; }
$t68 = $l5 + 16; $t69 = $l8; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$l1 = $l8;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t70 = $l5;
if ($t70) { break 1; }
$t71 = C1786::f1786($l3, 4, 32);
$l1 = $t71;
} while (false);
$l1 = $l1;
$t72 = ($l1 === 0);
if ($t72) { break 3; }
$t73 = $l1 + 4; $t74 = $l6; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1; $t76 = $l4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 28; $t78 = 4294967295; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l1 + 24; $t80 = $l7; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2 + 44; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l1 + 8; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l2 + 52; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l1 + 16; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$l4 = 1;
$l1 = $l1;
break 2;
} while (false);
C1504::f1504(($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t87 = $l2 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l2 + 12; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = C716::f716(unpack('V', $__astroPHP_M, $t87)[1], unpack('V', $__astroPHP_M, $t88)[1]);
C144::f144($l1, $t89);
$t90 = $l1 + 544; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
C1596::f1596($l2, unpack('V', $__astroPHP_M, $t90)[1]);
$t91 = $l2; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$l4 = ord($__astroPHP_M[$t91]);
$t92 = $l2 + 4; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l1 = unpack('V', $__astroPHP_M, $t92)[1];
} while (false);
$t93 = $l0; $t94 = $l4; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$t95 = $l0 + 4; $t96 = $l1; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
