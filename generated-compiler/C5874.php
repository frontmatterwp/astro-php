<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5874 {
public static function f5874($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0 + 97; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 84; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF);
$t3 = $l2 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = ((unpack('V', $__astroCompiler_M, $t3)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t4 = $l2 + 32; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l3 === 0);
if ($t5) { break 2; }
do {
$t6 = C6171::f6171($l4);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
do {
do {
$t8 = C6172::f6172($l4);
$l5 = $t8;
$t9 = ($l5 === 0);
if ($t9) { break 1; }
C6306::f6306(($l2 + 24) & 0xFFFFFFFF, $l5);
$t10 = $l2 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l2 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
break 2;
} while (false);
C6306::f6306(($l2 + 16) & 0xFFFFFFFF, $l4);
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
} while (false);
$t14 = $l4; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l5 = (int)((((ord($__astroCompiler_M[$t14])) & 6) === 2));
$t15 = $l2 + 92; $t16 = ($l5) ? 10 : 7; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 88; $t18 = ($l5) ? 1151819 : 1151808; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 104; $t20 = 10; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 100; $t22 = ($l2 + 88) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C5646::f5646(($l2 + 40) & 0xFFFFFFFF, 1076609, ($l2 + 100) & 0xFFFFFFFF);
$t23 = C5395::f5395(($l5) ? 1151815 : 1151804, 4, ($l2 + 40) & 0xFFFFFFFF);
$t24 = C6877::f6877($t23, $l7, $l6);
C5648::f5648($l1, $t24);
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t25 = $l0 + 98; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ord($__astroCompiler_M[$t25]);
if ($t26) { break 1; }
$t27 = C5792::f5792($l1);
$t28 = $t27;
if ($t28) { break 1; }
$t29 = $l0 + 84; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t29)[1]) + 8) & 0xFFFFFFFF);
$t30 = $l2 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l2 + 12; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = unpack('V', $__astroCompiler_M, $t31)[1];
$l4 = 0;
$t32 = C5307::f5307(4);
$l3 = $t32;
$t33 = $l3; $t34 = 0; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 72; $t36 = ($l5 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 68; $t38 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 64; $t40 = ($l3 + 4) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 60; $t42 = 1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 56; $t44 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 52; $t46 = $l3; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 40; $t48 = 0; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l7 = ($l2 + 52) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = $l4;
C5875::f5875(($l2 + 76) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF);
do {
do {
do {
do {
$t49 = $l2 + 76; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ((unpack('V', $__astroCompiler_M, $t49)[1]) !== 1);
if ($t50) { break 1; }
$t51 = $l2 + 80; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l3 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l3 === 0);
if ($t52) { break 4; }
$t53 = $l3; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$t54 = ((ord($__astroCompiler_M[$t53])) !== 1);
if ($t54) { break 4; }
$t55 = $l2 + 84; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l4 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = (unpack('V', $__astroCompiler_M, $t56)[1]) + 40; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$t58 = C6173::f6173(ord($__astroCompiler_M[$t57]));
$t59 = $t58;
if ($t59) { break 4; }
$t60 = $l3 + 4; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l6 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l6 + 45; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ord($__astroCompiler_M[$t61]);
if ($t62) { break 4; }
$t63 = $l6 + 32; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = (unpack('V', $__astroCompiler_M, $t63)[1]) + 64; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = ((ord($__astroCompiler_M[$t64])) !== 3);
if ($t65) { break 4; }
do {
$t66 = ($l4 === 0);
if ($t66) { break 1; }
$t67 = $l4; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = ((ord($__astroCompiler_M[$t67])) !== 1);
if ($t68) { break 1; }
$t69 = $l4 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
C6145::f6145(($l2 + 88) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t69)[1]) + 24) & 0xFFFFFFFF);
C6145::f6145(($l2 + 100) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$t70 = $l2 + 88; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l4 = (int)(((unpack('V', $__astroCompiler_M, $t70)[1]) === 4294967294));
$t71 = $l2 + 100; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l8 = (int)(((unpack('V', $__astroCompiler_M, $t71)[1]) === 4294967294));
$l6 = $l4 & $l8;
do {
$t72 = $l4;
if ($t72) { break 1; }
$t73 = $l8;
if ($t73) { break 1; }
$t74 = C5876::f5876(($l2 + 88) & 0xFFFFFFFF, ($l2 + 100) & 0xFFFFFFFF);
$l6 = $t74;
} while (false);
C5386::f5386(($l2 + 100) & 0xFFFFFFFF);
C5386::f5386(($l2 + 88) & 0xFFFFFFFF);
$l4 = 1;
$t75 = $l6;
if ($t75) { continue 6; }
$t76 = $l3 + 4; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l6 = unpack('V', $__astroCompiler_M, $t76)[1];
} while (false);
C6145::f6145(($l2 + 100) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$t77 = $l2 + 100; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l4 = unpack('V', $__astroCompiler_M, $t77)[1];
C5386::f5386(($l2 + 100) & 0xFFFFFFFF);
$t78 = ((int)(($l4 === 4294967294))) & ($l5 ^ 1);
if ($t78) { break 4; }
$t79 = $l3 + 4; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = (unpack('V', $__astroCompiler_M, $t79)[1]) + 41; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$t81 = C6174::f6174(ord($__astroCompiler_M[$t80]));
$l4 = $t81;
$t82 = $l3 + 4; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C6306::f6306($l2, ((unpack('V', $__astroCompiler_M, $t82)[1]) + 24) & 0xFFFFFFFF);
$t83 = $l2 + 4; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l3 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l2; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l5 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l4;
if ($t85) { break 2; }
$t86 = C5396::f5396(1151948, 4, 1151952, 80);
$l4 = $t86;
break 3;
} while (false);
$t87 = $l2 + 52; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = ((unpack('V', $__astroCompiler_M, $t87)[1]) === 0);
if ($t88) { break 5; }
C5877::f5877($l7);
break 5;
} while (false);
$t89 = C5396::f5396(1152215, 4, 1152219, 38);
$l4 = $t89;
} while (false);
$t90 = C6877::f6877($l4, $l5, $l3);
C5648::f5648($l1, $t90);
} while (false);
$l4 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t91 = $l0 + 32; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = ((unpack('V', $__astroCompiler_M, $t91)[1]) === 0);
if ($t92) { break 1; }
C5878::f5878(($l0 + 24) & 0xFFFFFFFF, $l1, 1150478, 5);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
