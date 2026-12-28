<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3568 {
public static function f3568($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l8 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
$l9 = 0;
$t0 = $l8 + 80; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l8 + 72; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l8 + 84; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l10 = ord($__astroCompiler_M[$t7]);
$t8 = (($l2 & 255) === $l10);
if ($t8) { break 1; }
$t9 = ($l10 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = unpack('V', $__astroCompiler_M, $t10)[1];
if ($t11) { break 1; }
$l11 = ($l1 + 320) & 0xFFFFFFFF;
$l9 = 0;
$l12 = 4;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C3569::f3569(($l8 + 64) & 0xFFFFFFFF, $l1);
$t12 = $l8 + 68; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l13 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l8 + 92; $t14 = $l13; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 64; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l10 = ord($__astroCompiler_M[$t15]);
$t16 = $l8 + 88; $t17 = $l10; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
do {
do {
do {
do {
do {
do {
$t18 = ($l10 + 4294967232) & 0xFFFFFFFF;
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 1; } else { break 2; }
} while (false);
do {
$t19 = $l13 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l14 = ord($__astroCompiler_M[$t19]);
$t20 = ($l14 === 14);
if ($t20) { break 1; }
$t21 = ($l14 !== 32);
if ($t21) { break 6; }
$t22 = $l13 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l14 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l14 + 8; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ord($__astroCompiler_M[$t23]);
if ($t24) { break 6; }
$t25 = $l14 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = C3570::f3570(((unpack('V', $__astroCompiler_M, $t25)[1]) + 8) & 0xFFFFFFFF, 1114500);
$t27 = ($t26 === 0);
if ($t27) { break 6; }
} while (false);
$l14 = $l6;
$t28 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ((unpack('V', $__astroCompiler_M, $t28)[1]) === 0);
if ($t29) { break 4; }
$t30 = $l6 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l14 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l15 = unpack('V', $__astroCompiler_M, $t31)[1];
C6306::f6306(($l8 + 56) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t32 = $l8 + 56; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l8 + 60; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = C3571::f3571($l15, $l14, unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1]);
$l15 = $t34;
$l14 = $l6;
break 3;
} while (false);
do {
$l14 = (int)(($l10 === 24));
$t35 = ($l14 === 0);
if ($t35) { break 1; }
$t36 = $l13 + 44; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ord($__astroCompiler_M[$t36]);
if ($t37) { break 2; }
} while (false);
do {
$t38 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = ((unpack('V', $__astroCompiler_M, $t38)[1]) !== 1);
if ($t39) { break 1; }
$t40 = $l7 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l15 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l7 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l16 = unpack('V', $__astroCompiler_M, $t41)[1];
C6306::f6306(($l8 + 48) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t42 = $l8 + 48; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l8 + 52; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = C3572::f3572(unpack('V', $__astroCompiler_M, $t42)[1], unpack('V', $__astroCompiler_M, $t43)[1], $l16, $l15);
C3573::f3573($l11, $t44);
} while (false);
$t45 = ($l14 === 0);
if ($t45) { break 4; }
$t46 = $l13 + 44; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) !== 1);
if ($t47) { break 4; }
} while (false);
$l14 = $l7;
$t48 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ((unpack('V', $__astroCompiler_M, $t48)[1]) === 0);
if ($t49) { break 2; }
$t50 = $l6 + 8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l14 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l6 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l15 = unpack('V', $__astroCompiler_M, $t51)[1];
C6306::f6306(($l8 + 40) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t52 = $l8 + 40; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l8 + 44; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = C3574::f3574(unpack('V', $__astroCompiler_M, $t52)[1], unpack('V', $__astroCompiler_M, $t53)[1], $l15, $l14);
$l15 = $t54;
$l14 = $l7;
} while (false);
C3573::f3573($l11, $l15);
} while (false);
C6306::f6306(($l8 + 32) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t55 = $l8 + 32; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l14 + 4; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l14; $t59 = 1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
do {
$t60 = $l8 + 80; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = ($l9 !== (unpack('V', $__astroCompiler_M, $t60)[1]));
if ($t61) { break 1; }
$t62 = C2393::f2393(($l8 + 72) & 0xFFFFFFFF, $l9, 1);
$t63 = (($t62 & 255) !== 2);
if ($t63) { break 3; }
$t64 = $l8 + 72; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l12 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l8 + 76; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l9 = unpack('V', $__astroCompiler_M, $t65)[1];
} while (false);
$l14 = ($l12 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t66 = $l14 + 4; $t67 = $l13; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l14; $t69 = $l10; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t70 = $l8 + 76; $t71 = $l9; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
do {
do {
$l13 = $l2 & 255;
$t72 = $l1 + 296; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$l14 = ((unpack('P', $__astroCompiler_M, $t72)[1]) & 0xFFFFFFFF);
$l10 = $l14 & 255;
$t73 = ($l13 === $l10);
if ($t73) { break 1; }
$t74 = ($l10 < 2);
if ($t74) { break 1; }
$t75 = $l1 + 312; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = ((unpack('V', $__astroCompiler_M, $t75)[1]) === 0);
if ($t76) { break 2; }
} while (false);
$t77 = $l8 + 80; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 8; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l8 + 72; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
break 5;
} while (false);
do {
$t83 = (($l3 & 255) === $l10);
if ($t83) { break 1; }
C3562::f3562(($l8 + 24) & 0xFFFFFFFF, $l2);
C3562::f3562(($l8 + 16) & 0xFFFFFFFF, $l3);
C3562::f3562(($l8 + 8) & 0xFFFFFFFF, $l14);
$t84 = $l8 + 24; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = $l8 + 28; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l8 + 16; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l8 + 20; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l8 + 8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l8 + 12; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l1 + 288; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$l17 = unpack('P', $__astroCompiler_M, $t90)[1];
$t91 = C3563::f3563(unpack('V', $__astroCompiler_M, $t84)[1], unpack('V', $__astroCompiler_M, $t85)[1], unpack('V', $__astroCompiler_M, $t86)[1], unpack('V', $__astroCompiler_M, $t87)[1], unpack('V', $__astroCompiler_M, $t88)[1], unpack('V', $__astroCompiler_M, $t89)[1], ($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF), $l4, $l5);
C3536::f3536($l1, $t91);
$t92 = $l8 + 80; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 8; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l8 + 72; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
break 5;
} while (false);
C3564::f3564($l1, $l3);
$t98 = $l1 + 296; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$t99 = ($l13 !== (ord($__astroCompiler_M[$t98])));
if ($t99) { continue 1; }
break;
}
$t100 = $l8 + 72; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l0; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l8 + 80; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 8; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l0 + 16; $t107 = 1; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 548; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l9 = ((unpack('V', $__astroCompiler_M, $t108)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 4;
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t109 = $l8 + 80; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 8; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l8 + 72; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$l1 = 16;
break 2;
} while (false);
$l9 = 0;
$l1 = 16;
} while (false);
$t115 = (($l0 + $l1) & 0xFFFFFFFF); $t116 = $l9; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$__astroCompiler_G0 = ($l8 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
