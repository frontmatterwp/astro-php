<?php
namespace AstroPHP\Internal\Generated;
final class C781 {
public static function f781($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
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
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) === 31);
if ($t1) { break 1; }
C515::f515(($l3 + 16) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l5 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l6 >= 24);
if ($t5) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l6 = (($l6 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t6 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l6 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l5 + 16; $t9 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l7 = $l6;
} while (false);
$l5 = $l7;
$l7 = $l5;
do {
$t10 = $l5;
if ($t10) { break 1; }
$t11 = C1786::f1786($l4, 4, 24);
$l7 = $t11;
} while (false);
$l7 = $l7;
$t12 = ($l7 === 0);
if ($t12) { break 3; }
$t13 = $l3 + 32; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l7 + 16; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 24; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l7 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l3 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l7; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$l7 = $l7;
$l5 = 0;
break 2;
} while (false);
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l12 = unpack('P', $__astroPHP_M, $t22)[1];
$l7 = ($l12 & 0xFFFFFFFF);
do {
$t23 = $l1 + 298; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ((ord($__astroPHP_M[$t23])) !== 1);
if ($t24) { break 1; }
C150::f150($l1, $l7, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t25 = $l1 + 292; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 548; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C151::f151(($l3 + 16) & 0xFFFFFFFF, $l1);
$t28 = $l3 + 16; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l12 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l3 + 24; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 296; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l1 + 288; $t33 = $l12; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l1 + 548; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l12 = (unpack('V', $__astroPHP_M, $t34)[1]) | -4294967296;
$l7 = $l7;
$l5 = 1;
} while (false);
$l6 = $l5;
$l4 = $l7;
$l13 = $l12;
do {
do {
$t35 = $l1 + 296; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = (((((unpack('P', $__astroPHP_M, $t35)[1]) & 0xFFFFFFFF)) & 255) === 59);
if ($t36) { break 1; }
$l5 = 255;
break 2;
} while (false);
do {
$t37 = $l1 + 298; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) !== 1);
if ($t38) { break 1; }
$t39 = $l1 + 288; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l12 = unpack('P', $__astroPHP_M, $t39)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t40 = $l1 + 292; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 548; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C151::f151(($l3 + 16) & 0xFFFFFFFF, $l1);
$t43 = $l3 + 16; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l12 = unpack('P', $__astroPHP_M, $t43)[1];
$t44 = $l3 + 24; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l1 + 296; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l1 + 288; $t48 = $l12; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
C184::f184(($l3 + 8) & 0xFFFFFFFF, $l1);
$t49 = $l3 + 12; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l3 + 8; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$l5 = ord($__astroPHP_M[$t50]);
$t51 = $l1 + 548; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l12 = ((unpack('V', $__astroPHP_M, $t51)[1]) << (32 & 63)) | ($l12 & 4294967295);
} while (false);
$l12 = $l12;
$l8 = $l7;
$t52 = $l1 + 548; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l9 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l1 + 544; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l7 = unpack('V', $__astroPHP_M, $t53)[1];
$l1 = 0;
do {
$l5 = $l5;
$t54 = (($l5 & 255) === 255);
if ($t54) { break 1; }
do {
do {
$t55 = $l7 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l10 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l10 + 16; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l11 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l11 >= 20);
if ($t57) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l11 = (($l11 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t58 = $l10; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ($l11 < (unpack('V', $__astroPHP_M, $t58)[1]));
if ($t59) { break 1; }
$t60 = $l10 + 16; $t61 = $l11; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l1 = $l11;
} while (false);
$l10 = $l1;
$l1 = $l10;
do {
$t62 = $l10;
if ($t62) { break 1; }
$t63 = C1786::f1786($l7, 4, 20);
$l1 = $t63;
} while (false);
$l1 = $l1;
$t64 = ($l1 === 0);
if ($t64) { break 2; }
$t65 = $l1 + 16; $t66 = 4294967295; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 12; $t68 = $l8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 8; $t70 = $l5; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$t71 = $l1; $t72 = $l12; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$l1 = $l1;
} while (false);
$l8 = $l1;
do {
do {
$t73 = $l7 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l5 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l5 + 16; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l10 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l10 >= 36);
if ($t75) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t76 = $l5; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = ($l10 < (unpack('V', $__astroPHP_M, $t76)[1]));
if ($t77) { break 1; }
$t78 = $l5 + 16; $t79 = $l10; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$l1 = $l10;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t80 = $l5;
if ($t80) { break 1; }
$t81 = C1786::f1786($l7, 4, 36);
$l1 = $t81;
} while (false);
$l1 = $l1;
$t82 = ($l1 === 0);
if ($t82) { break 1; }
$t83 = $l1 + 32; $t84 = 1; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255);
$t85 = $l1 + 28; $t86 = 4294967295; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l1 + 24; $t88 = $l8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l1 + 16; $t90 = $l13; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l1 + 12; $t92 = $l4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 8; $t94 = $l6; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$t95 = $l1 + 4; $t96 = $l9; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l1; $t98 = $l2; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 4; $t100 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0; $t102 = 30; if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
