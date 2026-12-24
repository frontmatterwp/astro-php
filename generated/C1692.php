<?php
namespace AstroPHP\Internal\Generated;
final class C1692 {
public static function f1692($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
C1700::f1700(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
$t3 = ($l5 !== 254);
if ($t3) { break 1; }
$l5 = 254;
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
break 2;
} while (false);
$t5 = $l2 + 21; if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 28; $t7 = (ord($__astroPHP_M[$t5]) | (ord($__astroPHP_M[$t5 + 1]) << 8)); if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l2 + 23; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = $l2 + 30; $t10 = ord($__astroPHP_M[$t8]); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$l5 = $l5;
$t11 = $l2 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l8 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
} while (false);
$l6 = $l6;
$l8 = $l8;
$l7 = $l7;
do {
do {
do {
do {
do {
$l5 = $l5;
$t14 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 3; } else { break 2; }
} while (false);
$t15 = $l0; $t16 = 254; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 4; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 4;
} while (false);
$t19 = $l1 + 20; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l9 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l9 >= (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l10 = ((unpack('V', $__astroPHP_M, $t22)[1]) + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t23 = $l10 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ((unpack('V', $__astroPHP_M, $t23)[1]) !== 45);
if ($t24) { break 1; }
$t25 = $l10 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 24; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 20; $t29 = ($l9 + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C1700::f1700(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t30 = $l2 + 20; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l9 = ord($__astroPHP_M[$t30]);
$t31 = ($l9 !== 254);
if ($t31) { break 1; }
$l9 = 254;
$t32 = $l2 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l11 = unpack('V', $__astroPHP_M, $t32)[1];
break 2;
} while (false);
$t33 = $l2 + 21; if ($t33 < 0 || $t33 + 2 > $__astroPHP_N) __oob($t33);
$t34 = $l2 + 24; $t35 = (ord($__astroPHP_M[$t33]) | (ord($__astroPHP_M[$t33 + 1]) << 8)); if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255);
$t36 = $l2 + 23; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$t37 = $l2 + 26; $t38 = ord($__astroPHP_M[$t36]); if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$l9 = $l9;
$t39 = $l2 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l10 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l12 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l2 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l11 = unpack('V', $__astroPHP_M, $t41)[1];
} while (false);
$l11 = $l11;
$l12 = $l12;
$l10 = $l10;
do {
do {
$l9 = $l9;
$t42 = ($l9 + 4294967042) & 0xFFFFFFFF;
if ($t42 === 0) { break 1; } elseif ($t42 === 1) { break 3; } else { break 2; }
} while (false);
$t43 = $l0; $t44 = 254; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l0 + 4; $t46 = $l11; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
break 4;
} while (false);
C1744::f1744($l2, $l6, $l8, $l11, $l12);
$t47 = $l2 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l3 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
do {
$t49 = ($l10 < $l7);
if ($t49) { break 1; }
do {
do {
$t50 = $l1 + 52; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l13 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l13 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l14 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l14 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l15 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l15 >= 40);
if ($t53) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l15 = (($l15 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t54 = $l14; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l15 < (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
$t56 = $l14 + 16; $t57 = $l15; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l1 = $l15;
} while (false);
$l14 = $l1;
$l1 = $l14;
do {
$t58 = $l14;
if ($t58) { break 1; }
$t59 = C1786::f1786($l13, 4, 40);
$l1 = $t59;
} while (false);
$l1 = $l1;
$t60 = ($l1 === 0);
if ($t60) { break 3; }
$t61 = $l1 + 20; $t62 = $l5; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
$t63 = $l1 + 16; $t64 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 12; $t66 = $l8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 8; $t68 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 4; $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1; $t72 = $l4; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 28; if ($t73 < 0 || $t73 + 2 > $__astroPHP_N) __oob($t73);
$t74 = $l1 + 21; $t75 = (ord($__astroPHP_M[$t73]) | (ord($__astroPHP_M[$t73 + 1]) << 8)); if ($t74 < 0 || $t74 + 2 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255);
$t76 = $l2 + 30; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$t77 = $l1 + 23; $t78 = ord($__astroPHP_M[$t76]); if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255);
$t79 = $l1 + 36; $t80 = $l9; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255);
$t81 = $l1 + 32; $t82 = $l10; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l1 + 28; $t84 = $l12; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l1 + 24; $t86 = $l11; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l2 + 24; if ($t87 < 0 || $t87 + 2 > $__astroPHP_N) __oob($t87);
$t88 = $l1 + 37; $t89 = (ord($__astroPHP_M[$t87]) | (ord($__astroPHP_M[$t87 + 1]) << 8)); if ($t88 < 0 || $t88 + 2 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255);
$t90 = $l2 + 26; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$t91 = $l1 + 39; $t92 = ord($__astroPHP_M[$t90]); if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255);
$t93 = $l0 + 4; $t94 = $l1; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0; $t96 = 0; if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255);
break 4;
} while (false);
$t97 = C1690::f1690($l4, $l3, 1117049, 9);
$l1 = $t97;
$t98 = $l0; $t99 = 254; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
$t100 = $l0 + 4; $t101 = $l1; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
break 3;
} while (false);
$t102 = $l1 + 24; $t103 = $l3; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 20; $t105 = $l4; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0 + 4; $t107 = 0; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0; $t109 = 255; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255);
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
