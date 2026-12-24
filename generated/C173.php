<?php
namespace AstroPHP\Internal\Generated;
final class C173 {
public static function f173($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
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
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
C174::f174(($l6 + 48) & 0xFFFFFFFF, $l1);
$t18 = C175::f175(($l6 + 32) & 0xFFFFFFFF, 0, 1);
$l7 = $t18 & 255;
$t19 = ($l7 !== 2);
if ($t19) { break 2; }
$t20 = $l6 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l6 + 36; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l7 = unpack('V', $__astroPHP_M, $t21)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t20)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t22 = $l6 + 48; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l8; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l6 + 56; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l8 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l6 + 36; $t29 = ($l7 + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
do {
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$l7 = ((unpack('P', $__astroPHP_M, $t30)[1]) & 0xFFFFFFFF);
$t31 = (($l2 & 255) === ($l7 & 255));
if ($t31) { break 1; }
$t32 = (($l7 & 255) < 2);
if ($t32) { break 1; }
$t33 = $l1 + 312; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = unpack('V', $__astroPHP_M, $t33)[1];
if ($t34) { break 1; }
$l9 = (int)((((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$l7 = $l7;
$t35 = $l1 + 288; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l11 = unpack('P', $__astroPHP_M, $t35)[1];
$l8 = ($l11 & 0xFFFFFFFF);
$l10 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l8 = $l8;
do {
$l7 = $l7;
$t36 = (($l3 & 255) === ($l7 & 255));
if ($t36) { break 1; }
C154::f154(($l6 + 24) & 0xFFFFFFFF, $l2);
C154::f154(($l6 + 16) & 0xFFFFFFFF, $l3);
C154::f154(($l6 + 8) & 0xFFFFFFFF, $l7);
$t37 = $l6 + 24; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l6 + 28; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l6 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l6 + 20; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l6 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l6 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = C163::f163(unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1], unpack('V', $__astroPHP_M, $t39)[1], unpack('V', $__astroPHP_M, $t40)[1], unpack('V', $__astroPHP_M, $t41)[1], unpack('V', $__astroPHP_M, $t42)[1], $l8, $l10, $l4, $l5);
C144::f144($l1, $t43);
$t44 = $l6 + 40; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l6 + 32; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$l2 = 16;
$l1 = 0;
break 5;
} while (false);
do {
$t50 = $l9;
if ($t50) { break 1; }
$t51 = $l1 + 298; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (((ord($__astroPHP_M[$t51])) & 1) === 0);
if ($t52) { break 1; }
C150::f150($l1, $l8, $l10);
} while (false);
$t53 = $l1 + 292; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 548; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C151::f151(($l6 + 48) & 0xFFFFFFFF, $l1);
$t56 = $l6 + 48; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l11 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l6 + 56; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l12 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l1 + 296; $t59 = $l12; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l1 + 288; $t61 = $l11; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$l7 = $l2 & 255;
$t62 = ($l7 === ((($l12 & 0xFFFFFFFF)) & 255));
if ($t62) { break 3; }
C174::f174(($l6 + 48) & 0xFFFFFFFF, $l1);
do {
$t63 = $l6 + 36; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l6 + 40; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l8 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ((unpack('V', $__astroPHP_M, $t63)[1]) !== $l8);
if ($t65) { break 1; }
$t66 = C175::f175(($l6 + 32) & 0xFFFFFFFF, $l8, 1);
$l8 = $t66 & 255;
$t67 = ($l8 !== 2);
if ($t67) { break 7; }
} while (false);
$t68 = $l6 + 32; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l6 + 36; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l8 = unpack('V', $__astroPHP_M, $t69)[1];
$l10 = ((unpack('V', $__astroPHP_M, $t68)[1]) + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t70 = $l6 + 48; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l10; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l6 + 56; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l10 + 8; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l6 + 36; $t77 = ($l8 + 1) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 296; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l10 = unpack('V', $__astroPHP_M, $t78)[1];
$l8 = $l10 & 255;
$t79 = ($l7 === $l8);
if ($t79) { break 2; }
$t80 = ($l8 < 2);
if ($t80) { break 2; }
$l7 = $l10;
$t81 = $l1 + 288; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$l11 = unpack('P', $__astroPHP_M, $t81)[1];
$l8 = ($l11 & 0xFFFFFFFF);
$l10 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$t82 = $l1 + 312; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ((unpack('V', $__astroPHP_M, $t82)[1]) === 0);
if ($t83) { continue 1; }
break;
}
} while (false);
$t84 = $l6 + 40; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l0 + 8; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l6 + 32; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l0; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
$t90 = $l6 + 32; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l0; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l6 + 40; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l0 + 8; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l0 + 16; $t97 = 1; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l2 = 20;
$t98 = $l1 + 548; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l1 = ((unpack('V', $__astroPHP_M, $t98)[1]) + 4294967295) & 0xFFFFFFFF;
} while (false);
$t99 = (($l0 + $l2) & 0xFFFFFFFF); $t100 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l8 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
