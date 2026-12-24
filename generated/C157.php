<?php
namespace AstroPHP\Internal\Generated;
final class C157 {
public static function f157($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l11 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l4 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = (($l4 & 255) + 4294967289) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 4; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 4; } elseif ($t2 === 5) { break 4; } elseif ($t2 === 6) { break 2; } else { break 4; }
} while (false);
do {
$t3 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t3) { break 1; }
$t4 = $l1 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (((ord($__astroPHP_M[$t4])) & 1) === 0);
if ($t5) { break 1; }
C150::f150($l1, $l3, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t6 = $l1 + 292; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 548; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 32; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l11 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 40; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 296; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 288; $t14 = $l11; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
C451::f451(($l2 + 16) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 20; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l5 = ord($__astroPHP_M[$t16]);
break 2;
} while (false);
do {
$t17 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t17) { break 1; }
$t18 = $l1 + 298; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((ord($__astroPHP_M[$t18])) & 1) === 0);
if ($t19) { break 1; }
C150::f150($l1, $l3, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t20 = $l1 + 292; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 548; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t23 = $l2 + 32; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l11 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = $l2 + 40; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 296; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l1 + 288; $t28 = $l11; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$l4 = 0;
$l5 = 255;
} while (false);
$l6 = $l5;
$l7 = $l4;
do {
$t29 = $l1 + 296; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ((ord($__astroPHP_M[$t29])) === 99);
if ($t30) { break 1; }
C149::f149($l1, 99);
} while (false);
$t31 = $l1 + 292; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 548; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t34 = $l2 + 32; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l11 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = $l2 + 40; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 296; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l1 + 288; $t39 = $l11; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l2 + 40; $t41 = 0; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 32; $t43 = 4; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l1 + 544; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l2 + 44; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t47 = $l1 + 296; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l4 = ord($__astroPHP_M[$t47]);
$t48 = ($l4 > 13);
if ($t48) { break 1; }
$t49 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 8323;
if ($t49) { break 2; }
} while (false);
$t50 = ($l4 === 132);
if ($t50) { break 1; }
$t51 = $l1 + 312; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ((unpack('V', $__astroPHP_M, $t51)[1]) === 0);
if ($t52) { break 2; }
} while (false);
$t53 = $l2 + 32; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 16; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l2 + 40; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l0 + 24; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l0 + 32; $t60 = 4294967295; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 12; $t62 = $l7; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 8; $t64 = $l6; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = $l0; $t66 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 548; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l0 + 4; $t69 = unpack('V', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
break 4;
} while (false);
C152::f152(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t70 = $l2 + 12; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l5 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l2 + 28; $t72 = $l5; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 8; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$l4 = ord($__astroPHP_M[$t73]);
$t74 = $l2 + 24; $t75 = $l4; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
do {
$t76 = ($l4 !== 32);
if ($t76) { break 1; }
$t77 = $l5 + 28; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$t78 = C1585::f1585(ord($__astroPHP_M[$t77]));
$t79 = ($t78 === 0);
if ($t79) { break 1; }
C1504::f1504($l2, ($l2 + 24) & 0xFFFFFFFF);
$t80 = $l2; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l2 + 4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = C723::f723(unpack('V', $__astroPHP_M, $t80)[1], unpack('V', $__astroPHP_M, $t81)[1]);
$l9 = $t82;
do {
$t83 = $l1 + 328; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l10 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l1 + 320; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = ($l10 !== (unpack('V', $__astroPHP_M, $t84)[1]));
if ($t85) { break 1; }
C201::f201($l8);
} while (false);
$t86 = $l1 + 324; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = (((unpack('V', $__astroPHP_M, $t86)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t88 = $l9; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l1 + 328; $t90 = ($l10 + 1) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
} while (false);
do {
do {
$t91 = $l2 + 36; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = $l2 + 40; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l10 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = ((unpack('V', $__astroPHP_M, $t91)[1]) !== $l10);
if ($t93) { break 1; }
$t94 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l10, 1);
$l10 = $t94 & 255;
$t95 = ($l10 !== 2);
if ($t95) { break 2; }
} while (false);
$t96 = $l2 + 32; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = $l2 + 36; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l10 = unpack('V', $__astroPHP_M, $t97)[1];
$l9 = ((unpack('V', $__astroPHP_M, $t96)[1]) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t98 = $l9 + 4; $t99 = $l5; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l9; $t101 = $l4; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l2 + 36; $t103 = ($l10 + 1) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
continue 2;
} while (false);
break;
}
C1790::f1790($l10 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t104 = C724::f724($l3, ((__shru64($l11, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t104);
$t105 = $l1 + 544; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
C1595::f1595($l0, unpack('V', $__astroPHP_M, $t105)[1]);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
