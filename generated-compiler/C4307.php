<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4307 {
public static function f4307($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l3 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 207; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$l6 = $l5;
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 168);
if ($t3) { break 1; }
C4055::f4055(($l3 + 128) & 0xFFFFFFFF, $l1);
do {
$t4 = C2729::f2729($l2);
$t5 = $t4;
if ($t5) { break 1; }
$l7 = ($l1 + 320) & 0xFFFFFFFF;
C5931::f5931(($l3 + 40) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
$t6 = $l3 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 20);
$t7 = $l3 + 40; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l8 === 0);
if ($t8) { break 2; }
$t9 = $l9; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l9 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C4289::f4289(unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1]);
C3573::f3573($l7, $t11);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l9 = ($l9 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3929::f3929($l2, ($l3 + 128) & 0xFFFFFFFF);
$t12 = $l1 + 288; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
} while (false);
C3612::f3612(($l3 + 48) & 0xFFFFFFFF, $l1);
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l12 = unpack('P', $__astroCompiler_M, $t13)[1];
$l9 = 1;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l7 = ((unpack('P', $__astroCompiler_M, $t14)[1]) & 0xFFFFFFFF);
$l8 = $l7 & 255;
$t15 = ($l8 !== 39);
if ($t15) { break 1; }
$l8 = 0;
$l7 = 0;
break 2;
} while (false);
do {
$t16 = ($l8 === 49);
if ($t16) { break 1; }
$t17 = ($l8 !== 81);
if ($t17) { break 3; }
$l7 = 1;
$l8 = 0;
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l8 = 1;
$l7 = 0;
} while (false);
C3604::f3604($l1);
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l13 = unpack('P', $__astroCompiler_M, $t18)[1];
$t19 = (((int)((($l13 & 256) === 0))) === 0);
if ($t19) { break 1; }
$l10 = ($l12 & 0xFFFFFFFF);
$l11 = (($l13 & 0xFFFFFFFF)) & 255;
$t20 = $l8 & ((int)(($l11 === 9)));
if ($t20) { break 6; }
$t21 = $l9 & ((int)(($l11 === 22)));
if ($t21) { break 3; }
$t22 = ($l7 === 0);
if ($t22) { break 1; }
C5931::f5931(($l3 + 32) & 0xFFFFFFFF, $l2);
$l8 = ($l1 + 320) & 0xFFFFFFFF;
$t23 = $l3 + 36; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l9 = __mul32((unpack('V', $__astroCompiler_M, $t23)[1]), 20);
$t24 = $l3 + 32; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l2 = unpack('V', $__astroCompiler_M, $t24)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l9 === 0);
if ($t25) { break 2; }
$t26 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = C4245::f4245(unpack('V', $__astroCompiler_M, $t26)[1], unpack('V', $__astroCompiler_M, $t27)[1]);
C3573::f3573($l8, $t28);
$l9 = ($l9 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l3 + 144; $t30 = 0; if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255);
$t31 = $l3 + 128; $t32 = 0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C4314::f4314(($l3 + 24) & 0xFFFFFFFF, $l1, $l10, ($l3 + 128) & 0xFFFFFFFF);
$t33 = $l3 + 28; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$l8 = 66;
break 8;
} while (false);
__copy($__astroCompiler_M, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 80);
C3614::f3614($l1, ($l3 + 128) & 0xFFFFFFFF);
$t34 = $l1 + 296; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l7 = ord($__astroCompiler_M[$t34]);
$l9 = 0;
} while (false);
$t35 = (($l7 & 255) === 9);
if ($t35) { break 2; }
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l2);
$l5 = ($l1 + 320) & 0xFFFFFFFF;
$t36 = $l3 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l8 = __mul32((unpack('V', $__astroCompiler_M, $t36)[1]), 20);
$t37 = $l3 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l2 = unpack('V', $__astroCompiler_M, $t37)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t38 = ($l8 === 0);
if ($t38) { break 4; }
$t39 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = C4245::f4245(unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1]);
C3573::f3573($l5, $t41);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5931::f5931(($l3 + 16) & 0xFFFFFFFF, $l2);
$l8 = ($l1 + 320) & 0xFFFFFFFF;
$t42 = $l3 + 20; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l9 = __mul32((unpack('V', $__astroCompiler_M, $t42)[1]), 20);
$t43 = $l3 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l2 = unpack('V', $__astroCompiler_M, $t43)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t44 = ($l9 === 0);
if ($t44) { break 2; }
$t45 = $l2; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = C4245::f4245(unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1]);
C3573::f3573($l8, $t47);
$l9 = ($l9 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 64;
$t48 = C4315::f4315($l1, $l6, 1, 5);
$l2 = $t48;
$t49 = (($l4 & 1) === 0);
if ($t49) { break 5; }
$t50 = $l2 + 68; $t51 = 1; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
break 5;
} while (false);
$t52 = $l3 + 144; $t53 = 0; if ($t52 < 0 || $t52 + 2 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255);
$t54 = $l3 + 128; $t55 = 0; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 8; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l3 + 216; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l2; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l3 + 208; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = C4225::f4225($l1, $l5, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$l2 = $t62;
$l8 = 65;
break 3;
} while (false);
do {
$t63 = (($l7 & 255) === 22);
if ($t63) { break 1; }
C3583::f3583($l3, $l1);
$t64 = $l3 + 4; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l2 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l3; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$l8 = ord($__astroCompiler_M[$t65]);
C4031::f4031($l1);
$t66 = ($l9 === 0);
if ($t66) { break 5; }
C3642::f3642(($l3 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
$l8 = 64;
$t67 = C4315::f4315($l1, $l6, 0, 5);
$l2 = $t67;
$t68 = (($l4 & 1) === 0);
if ($t68) { break 2; }
$t69 = $l2 + 68; $t70 = 1; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
break 2;
} while (false);
$t71 = $l1 + 544; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l9 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l3 + 216; $t73 = 0; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
$t74 = $l3 + 208; $t75 = $l10; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 548; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l3 + 212; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
C3677::f3677(($l3 + 128) & 0xFFFFFFFF, $l9, ($l3 + 208) & 0xFFFFFFFF);
$t79 = $l3 + 144; $t80 = 64; if ($t79 < 0 || $t79 + 2 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255);
$t81 = $l2 + 8; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l3 + 216; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l2; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l3 + 208; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = C4225::f4225($l1, $l5, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$l2 = $t87;
$l8 = 65;
break 2;
} while (false);
$t88 = ($l9 === 0);
if ($t88) { break 2; }
} while (false);
C3642::f3642(($l3 + 48) & 0xFFFFFFFF);
} while (false);
$t89 = $l0; $t90 = $l8; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255);
$t91 = $l0 + 4; $t92 = $l2; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 224) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
