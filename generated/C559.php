<?php
namespace AstroPHP\Internal\Generated;
final class C559 {
public static function f559($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l15 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
C468::f468(($l4 + 24) & 0xFFFFFFFF, $l1, $l15, unpack('P', $__astroPHP_M, $t1)[1]);
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = (((((((unpack('P', $__astroPHP_M, $t4)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t5) { break 1; }
$t6 = $l1 + 298; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (((ord($__astroPHP_M[$t6])) & 1) === 0);
if ($t7) { break 1; }
$t8 = $l1 + 288; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l16 = unpack('P', $__astroPHP_M, $t8)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t9 = $l1 + 292; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 548; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t12 = $l4 + 32; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l16 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l4 + 40; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 296; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1 + 288; $t17 = $l16; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l7 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$l8 = ($l15 & 0xFFFFFFFF);
$t18 = C249::f249($l6, $l5);
$l9 = $t18;
do {
do {
do {
$t19 = (($l3 & 255) > 12);
if ($t19) { break 1; }
do {
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ((ord($__astroPHP_M[$t20])) === 25);
if ($t21) { break 1; }
C149::f149($l1, 25);
} while (false);
do {
$t22 = $l1 + 298; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) !== 1);
if ($t23) { break 1; }
$t24 = $l1 + 288; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l15 = unpack('P', $__astroPHP_M, $t24)[1];
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t25 = $l1 + 292; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 548; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t28 = $l4 + 32; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l15 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l4 + 40; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 296; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l1 + 288; $t33 = $l15; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
C560::f560(($l4 + 16) & 0xFFFFFFFF, $l1, 13);
$t34 = $l4 + 20; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
do {
$t35 = $l4 + 16; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l10 = ord($__astroPHP_M[$t35]);
$t36 = ($l10 !== 31);
if ($t36) { break 1; }
$t37 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l3 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = C561::f561(unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1]);
C144::f144($l1, $t39);
$t40 = $l1 + 544; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
C1621::f1621(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t40)[1]);
$t41 = $l4 + 8; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l5 = ord($__astroPHP_M[$t41]);
$t42 = $l4 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
break 4;
} while (false);
$t43 = $l1 + 548; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l11 = unpack('V', $__astroPHP_M, $t43)[1];
do {
do {
$t44 = $l1 + 544; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l12 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l12 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l13 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l13 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l14 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l14 >= 44);
if ($t47) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l14 = (($l14 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t48 = $l13; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l14 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l13 + 16; $t51 = $l14; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l1 = $l14;
} while (false);
$l13 = $l1;
$l1 = $l13;
do {
$t52 = $l13;
if ($t52) { break 1; }
$t53 = C1786::f1786($l12, 4, 44);
$l1 = $t53;
} while (false);
$l1 = $l1;
$t54 = ($l1 === 0);
if ($t54) { break 2; }
$t55 = $l1 + 40; $t56 = 4294967295; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 36; $t58 = $l3; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1 + 32; $t60 = $l10; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = $l1 + 28; $t62 = 4294967295; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 24; $t64 = $l9; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 20; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 16; $t68 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 12; $t70 = $l7; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1 + 8; $t72 = $l8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 4; $t74 = $l11; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1; $t76 = $l2; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l5 = 31;
$l1 = $l1;
break 3;
} while (false);
$t77 = C562::f562($l8, $l7);
C144::f144($l1, $t77);
$t78 = $l1 + 544; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
C1621::f1621($l4, unpack('V', $__astroPHP_M, $t78)[1]);
$t79 = $l4; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$l5 = ord($__astroPHP_M[$t79]);
$t80 = $l4 + 4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l1 = unpack('V', $__astroPHP_M, $t80)[1];
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = $l0; $t82 = $l5; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 4; $t84 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
