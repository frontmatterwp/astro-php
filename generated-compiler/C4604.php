<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4604 {
public static function f4604($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l5 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 0;
$t0 = $l5 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l5 + 44; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$l8 = 4;
$l9 = 0;
$l10 = 1;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l12 = ((unpack('P', $__astroCompiler_M, $t7)[1]) & 0xFFFFFFFF);
$l13 = $l12 & 255;
$t8 = ($l13 < 2);
if ($t8) { break 1; }
$t9 = ($l13 === 133);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = unpack('V', $__astroCompiler_M, $t10)[1];
if ($t11) { break 1; }
$t12 = $l1 + 288; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l15 = unpack('P', $__astroCompiler_M, $t12)[1];
do {
do {
$t13 = (($l10 & 1) === 0);
if ($t13) { break 1; }
$l10 = ($l15 & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t14 = ($l13 !== 100);
if ($t14) { break 1; }
C3604::f3604($l1);
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) === 133);
if ($t16) { break 2; }
$t17 = $l1 + 288; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l10 = unpack('V', $__astroCompiler_M, $t17)[1];
break 3;
} while (false);
C3562::f3562(($l5 + 24) & 0xFFFFFFFF, $l12);
$t18 = $l5 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l5 + 28; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = C3563::f3563(1116424, 1, 1116372, 1, unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
C3536::f3536($l1, $t20);
break 3;
} while (false);
$t21 = ($l6 === 0);
if ($t21) { break 2; }
$t22 = $l1 + 553; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = (ord($__astroCompiler_M[$t22])) & 64;
if ($t23) { break 2; }
$t24 = C3605::f3605(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
C3573::f3573($l7, $t24);
break 2;
} while (false);
$t25 = ($l11 === 0);
if ($t25) { break 2; }
$t26 = $l6 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l13 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l6 + 24; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l9 = unpack('V', $__astroCompiler_M, $t27)[1];
do {
$t28 = $l6 + 44; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l6 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l6 === 0);
if ($t29) { break 1; }
$t30 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C7110::f7110(($l5 + 16) & 0xFFFFFFFF, $l9, $l13, unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1]);
$t32 = $l5 + 20; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l13 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l5 + 16; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l9 = unpack('V', $__astroCompiler_M, $t33)[1];
} while (false);
$t34 = C4607::f4607($l9, $l13);
C3536::f3536($l1, $t34);
} while (false);
$t35 = $l5 + 40; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l5 + 32; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l0 + 16; $t42 = $l11; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 128) & 0xFFFFFFFF;
return;
} while (false);
C4055::f4055(($l5 + 48) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t43 = $l1 + 296; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = ((ord($__astroCompiler_M[$t43])) === 102);
if ($t44) { break 1; }
$t45 = $l5 + 56; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l5 + 120; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l5 + 48; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l5 + 112; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
C4608::f4608(($l5 + 64) & 0xFFFFFFFF, $l1, $l2, $l10, ($l5 + 112) & 0xFFFFFFFF);
do {
$t51 = $l5 + 40; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = ($l9 !== (unpack('V', $__astroCompiler_M, $t51)[1]));
if ($t52) { break 1; }
$t53 = C2733::f2733(($l5 + 32) & 0xFFFFFFFF, $l9, 1);
$t54 = (($t53 & 255) !== 2);
if ($t54) { break 3; }
$t55 = $l5 + 32; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l8 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l5 + 36; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l9 = unpack('V', $__astroCompiler_M, $t56)[1];
} while (false);
__copy($__astroCompiler_M, ($l8 + (__mul32($l9, 48))) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, 48);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t57 = $l5 + 36; $t58 = $l9; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$l11 = 0;
break 4;
} while (false);
C4332::f4332(($l5 + 64) & 0xFFFFFFFF, $l1);
$l11 = 0;
do {
$t59 = $l1 + 552; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = ((ord($__astroCompiler_M[$t59])) === 0);
if ($t60) { break 1; }
$t61 = C4185::f4185($l1);
$l11 = $t61;
$t62 = (($l2 & 255) > 1);
if ($t62) { break 1; }
$t63 = $l1 + 552; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = (ord($__astroCompiler_M[$t63])) & 1;
if ($t64) { break 3; }
} while (false);
C5931::f5931(($l5 + 8) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$t65 = $l5 + 12; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l13 = __mul32((unpack('V', $__astroCompiler_M, $t65)[1]), 20);
$t66 = $l5 + 8; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l6 = unpack('V', $__astroCompiler_M, $t66)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t67 = ($l13 === 0);
if ($t67) { break 3; }
$t68 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l6 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = C4245::f4245(unpack('V', $__astroCompiler_M, $t68)[1], unpack('V', $__astroCompiler_M, $t69)[1]);
C3573::f3573($l7, $t70);
$l13 = ($l13 + 4294967276) & 0xFFFFFFFF;
$l6 = ($l6 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t71 = $l1 + 548; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l14 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l1 + 544; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l12 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l5 + 56; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l5 + 120; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l5 + 48; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l5 + 112; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
do {
do {
do {
$t79 = $l12 + 8; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l13 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l13 + 16; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l6 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = ($l6 < 52);
if ($t81) { break 1; }
$l6 = (($l6 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t82 = $l13; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = ($l6 < (unpack('V', $__astroCompiler_M, $t82)[1]));
if ($t83) { break 1; }
$t84 = $l13 + 16; $t85 = $l6; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 2;
} while (false);
$t86 = C7214::f7214($l12, 4, 52);
$l6 = $t86;
$t87 = ($l6 === 0);
if ($t87) { break 2; }
} while (false);
$t88 = $l6 + 4; $t89 = $l14; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l6; $t91 = $l10; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l5 + 112; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l6 + 8; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l5 + 120; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l6 + 16; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l5 + 64; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l6 + 24; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l5 + 72; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l6 + 32; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l5 + 80; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l6 + 40; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l6 + 48; $t108 = 4294967295; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l6 + 44; $t110 = $l11; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$l11 = $l6;
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
