<?php
namespace AstroPHP\Internal\Generated;
final class C188 {
public static function f188($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l7 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l7);
if ($t8) { break 1; }
$t9 = ($l7 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l6 + 40; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l6 + 32; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l7 = 16;
$l1 = 0;
break 2;
} while (false);
C189::f189(($l6 + 48) & 0xFFFFFFFF, $l1);
$t18 = C190::f190(($l6 + 32) & 0xFFFFFFFF, 0, 1);
$l7 = $t18 & 255;
$t19 = ($l7 !== 2);
if ($t19) { break 2; }
$t20 = $l6 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l6 + 36; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t20)[1]) + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t22 = $l6 + 48; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l7; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l6 + 56; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l7 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l6 + 64; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l7 + 16; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l6 + 36; $t32 = ($l8 + 1) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
do {
do {
$t33 = $l1 + 296; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l7 = ((unpack('P', $__astroPHP_M, $t33)[1]) & 0xFFFFFFFF);
$t34 = (($l2 & 255) === ($l7 & 255));
if ($t34) { break 1; }
$t35 = (($l7 & 255) < 2);
if ($t35) { break 1; }
$t36 = $l1 + 312; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = unpack('V', $__astroPHP_M, $t36)[1];
if ($t37) { break 1; }
$l9 = (int)((((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$l7 = $l7;
$t38 = $l1 + 288; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l11 = unpack('P', $__astroPHP_M, $t38)[1];
$l8 = ($l11 & 0xFFFFFFFF);
$l10 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l8 = $l8;
do {
$l7 = $l7;
$t39 = (($l3 & 255) === ($l7 & 255));
if ($t39) { break 1; }
C154::f154(($l6 + 24) & 0xFFFFFFFF, $l2);
C154::f154(($l6 + 16) & 0xFFFFFFFF, $l3);
C154::f154(($l6 + 8) & 0xFFFFFFFF, $l7);
$t40 = $l6 + 24; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l6 + 28; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l6 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l6 + 20; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l6 + 8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l6 + 12; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = C163::f163(unpack('V', $__astroPHP_M, $t40)[1], unpack('V', $__astroPHP_M, $t41)[1], unpack('V', $__astroPHP_M, $t42)[1], unpack('V', $__astroPHP_M, $t43)[1], unpack('V', $__astroPHP_M, $t44)[1], unpack('V', $__astroPHP_M, $t45)[1], $l8, $l10, $l4, $l5);
C144::f144($l1, $t46);
$t47 = $l6 + 40; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0 + 8; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l6 + 32; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l0; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$l7 = 16;
$l1 = 0;
break 5;
} while (false);
do {
$t53 = $l9;
if ($t53) { break 1; }
$t54 = $l1 + 298; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = (((ord($__astroPHP_M[$t54])) & 1) === 0);
if ($t55) { break 1; }
C150::f150($l1, $l8, $l10);
} while (false);
$t56 = $l1 + 292; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l1 + 548; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
C151::f151(($l6 + 48) & 0xFFFFFFFF, $l1);
$t59 = $l6 + 48; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l11 = unpack('P', $__astroPHP_M, $t59)[1];
$t60 = $l6 + 56; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l12 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l1 + 296; $t62 = $l12; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l1 + 288; $t64 = $l11; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$l8 = $l2 & 255;
$t65 = ($l8 === ((($l12 & 0xFFFFFFFF)) & 255));
if ($t65) { break 3; }
C189::f189(($l6 + 48) & 0xFFFFFFFF, $l1);
do {
$t66 = $l6 + 36; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l6 + 40; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l7 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = ((unpack('V', $__astroPHP_M, $t66)[1]) !== $l7);
if ($t68) { break 1; }
$t69 = C190::f190(($l6 + 32) & 0xFFFFFFFF, $l7, 1);
$l7 = $t69 & 255;
$t70 = ($l7 !== 2);
if ($t70) { break 7; }
} while (false);
$t71 = $l6 + 32; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l6 + 36; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l10 = unpack('V', $__astroPHP_M, $t72)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t71)[1]) + (__mul32($l10, 24))) & 0xFFFFFFFF;
$t73 = $l6 + 48; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l7; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l6 + 56; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l7 + 8; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l6 + 64; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$t80 = $l7 + 16; $t81 = unpack('P', $__astroPHP_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$t82 = $l6 + 36; $t83 = ($l10 + 1) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l1 + 296; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l10 = unpack('V', $__astroPHP_M, $t84)[1];
$l7 = $l10 & 255;
$t85 = ($l8 === $l7);
if ($t85) { break 2; }
$t86 = ($l7 < 2);
if ($t86) { break 2; }
$l7 = $l10;
$t87 = $l1 + 288; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$l11 = unpack('P', $__astroPHP_M, $t87)[1];
$l8 = ($l11 & 0xFFFFFFFF);
$l10 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$t88 = $l1 + 312; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ((unpack('V', $__astroPHP_M, $t88)[1]) === 0);
if ($t89) { continue 1; }
break;
}
} while (false);
$t90 = $l6 + 40; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l0 + 8; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l6 + 32; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l0; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$l7 = 16;
$l1 = 0;
break 2;
} while (false);
$t96 = $l6 + 32; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l0; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l6 + 40; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$t100 = $l0 + 8; $t101 = unpack('P', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$t102 = $l0 + 16; $t103 = 1; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$l7 = 20;
$t104 = $l1 + 548; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l1 = ((unpack('V', $__astroPHP_M, $t104)[1]) + 4294967295) & 0xFFFFFFFF;
} while (false);
$t105 = (($l0 + $l7) & 0xFFFFFFFF); $t106 = $l1; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
