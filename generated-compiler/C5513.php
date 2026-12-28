<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5513 {
public static function f5513($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 204) & 0xFFFFFFFF;
$t0 = $l1 + 104; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C5719::f5719(($l2 + 64) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t0)[1]);
do {
$t1 = $l2 + 64; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = (ord($__astroCompiler_M[$t1])) & 254;
$t2 = ($l4 !== 16);
if ($t2) { break 1; }
$t3 = $l2 + 68; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
} while (false);
$t6 = $l1 + 240; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 244; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C5838::f5838(($l2 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1], $l1);
$t8 = $l2 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 60; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 76; $t11 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 108; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l2 + 84; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l10 = ($l1 + 120) & 0xFFFFFFFF;
$t15 = $l2 + 80; $t16 = $l10; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l11 = ($l1 + 284) & 0xFFFFFFFF;
$l12 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = C5793::f5793(($l2 + 80) & 0xFFFFFFFF);
$l5 = $t17;
$t18 = ($l5 === 0);
if ($t18) { break 2; }
do {
do {
do {
do {
$t19 = ($l8 === $l5);
if ($t19) { break 1; }
$t20 = C5772::f5772($l10, $l5);
$l13 = $t20;
$t21 = $l13 & 16;
if ($t21) { break 2; }
$l12 = $l5;
$t22 = (($l13 & 12) !== 4);
if ($t22) { continue 5; }
$t23 = C5770::f5770($l10, $l5);
$l5 = $t23;
C5690::f5690(($l2 + 48) & 0xFFFFFFFF, $l3, $l5);
$t24 = $l2 + 52; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 100; $t26 = unpack('V', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 48; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 96; $t29 = ord($__astroCompiler_M[$t27]); if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = C6299::f6299(($l2 + 96) & 0xFFFFFFFF);
$l13 = $t30;
C5719::f5719(($l2 + 40) & 0xFFFFFFFF, $l3, $l5);
$t31 = $l2 + 44; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
do {
$t32 = $l2 + 40; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l8 = ord($__astroCompiler_M[$t32]);
$t33 = ($l8 === 77);
if ($t33) { break 1; }
$t34 = ($l8 !== 9);
if ($t34) { break 7; }
do {
$t35 = $l5 + 29; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = ord($__astroCompiler_M[$t35]);
if ($t36) { break 1; }
$t37 = $l5 + 28; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = ((ord($__astroCompiler_M[$t37])) === 0);
if ($t38) { break 8; }
} while (false);
$t39 = $l5 + 20; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = ($l13 !== (unpack('V', $__astroCompiler_M, $t39)[1]));
if ($t40) { break 7; }
$t41 = ($l4 === 16);
if ($t41) { break 7; }
break 10;
} while (false);
$t42 = $l5 + 32; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ($l13 !== (unpack('V', $__astroCompiler_M, $t42)[1]));
if ($t43) { break 6; }
$t44 = ($l4 !== 16);
if ($t44) { break 9; }
$t45 = $l5 + 41; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = ord($__astroCompiler_M[$t45]);
if ($t46) { break 6; }
$t47 = C5739::f5739(($l1 + 248) & 0xFFFFFFFF, $l9);
C5690::f5690(($l2 + 32) & 0xFFFFFFFF, $l3, $t47);
$t48 = $l2 + 32; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = ((ord($__astroCompiler_M[$t48])) !== 75);
if ($t49) { break 3; }
$t50 = $l2 + 36; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l5 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = ($l5 === 0);
if ($t51) { break 3; }
$t52 = $l5 + 56; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$t53 = ((ord($__astroCompiler_M[$t52])) !== 255);
if ($t53) { break 9; }
$t54 = $l5 + 4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l13 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l5 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l0 + 4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l8 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l0; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l12 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = C5313::f5313(1151561, 50);
$t59 = C6882::f6882($t58, 1151611, 45);
$l10 = $t59;
C7098::f7098(($l2 + 96) & 0xFFFFFFFF, $l12, $l8);
C5247::f5247(($l2 + 120) & 0xFFFFFFFF, $l5, $l13, 1151656, 29);
$t60 = C5308::f5308($l10, ($l2 + 96) & 0xFFFFFFFF);
C5648::f5648($l1, $t60);
break 9;
} while (false);
do {
do {
$t61 = ($l12 === 0);
if ($t61) { break 1; }
$t62 = C5770::f5770($l10, $l12);
$l13 = $t62;
break 2;
} while (false);
$t63 = $l1 + 104; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l13 = unpack('V', $__astroCompiler_M, $t63)[1];
} while (false);
C5690::f5690(($l2 + 24) & 0xFFFFFFFF, $l3, $l13);
$t64 = $l2 + 28; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l2 + 100; $t66 = unpack('V', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l2 + 24; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = $l2 + 96; $t69 = ord($__astroCompiler_M[$t67]); if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
$t70 = C6299::f6299(($l2 + 96) & 0xFFFFFFFF);
$l12 = $t70;
$t71 = $l1 + 220; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$l14 = unpack('P', $__astroCompiler_M, $t71)[1];
$t72 = $l2 + 108; $t73 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 100; $t75 = $l14; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l2 + 96; $t77 = $l13; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5839::f5839(($l2 + 16) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
do {
do {
do {
$t78 = $l2 + 16; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$l13 = ord($__astroCompiler_M[$t78]);
$t79 = ($l13 === 255);
if ($t79) { break 1; }
$t80 = $l2 + 20; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l8 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l2 + 88; $t82 = $l13; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l2 + 92; $t84 = $l8; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = ($l13 + 4294967219) & 0xFFFFFFFF;
if ($t85 === 0) { break 11; } elseif ($t85 === 1) { break 6; } elseif ($t85 === 2) { break 3; } elseif ($t85 === 3) { break 3; } elseif ($t85 === 4) { break 7; } else { break 2; }
} while (false);
C11753::f11753(1148776, 40, 1153328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t86 = ($l13 === 156);
if ($t86) { break 3; }
} while (false);
$t87 = C6299::f6299(($l2 + 88) & 0xFFFFFFFF);
$l12 = $t87;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t88 = $l8 + 24; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = ($l12 === (unpack('V', $__astroCompiler_M, $t88)[1]));
if ($t89) { break 3; }
break 6;
} while (false);
$t90 = $l8 + 36; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$t91 = ((ord($__astroCompiler_M[$t90])) === 255);
if ($t91) { break 5; }
$t92 = $l8 + 40; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = ($l12 !== (unpack('V', $__astroCompiler_M, $t92)[1]));
if ($t93) { break 5; }
$t94 = ($l4 === 16);
if ($t94) { break 7; }
break 10;
} while (false);
$t95 = $l8 + 36; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$t96 = ((ord($__astroCompiler_M[$t95])) === 255);
if ($t96) { break 4; }
$t97 = $l8 + 40; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = ($l12 !== (unpack('V', $__astroCompiler_M, $t97)[1]));
if ($t98) { break 4; }
$t99 = ($l4 === 16);
if ($t99) { break 6; }
break 9;
} while (false);
$t100 = ($l4 === 16);
if ($t100) { break 5; }
break 8;
} while (false);
$t101 = ($l4 !== 16);
if ($t101) { break 7; }
break 5;
} while (false);
C11809::f11809(1153312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t102 = C5305::f5305($l11, ($l2 + 76) & 0xFFFFFFFF);
$l13 = $t102;
$t103 = $l13;
if ($t103) { break 1; }
$l13 = 0;
break 2;
} while (false);
$t104 = $l13; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l8 = unpack('V', $__astroCompiler_M, $t104)[1];
$l13 = 1;
} while (false);
C5838::f5838(($l2 + 8) & 0xFFFFFFFF, $l13, $l8, $l1);
$t105 = $l2 + 12; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l9 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l2 + 76; $t107 = $l9; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l2 + 8; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l8 = unpack('V', $__astroCompiler_M, $t108)[1];
$l12 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t109 = ($l4 === 16);
if ($t109) { break 1; }
$t110 = $l0 + 4; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l5 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l0; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l13 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = C5313::f5313(1151312, 91);
$t113 = C6877::f6877($t112, $l13, $l5);
$l5 = $t113;
break 2;
} while (false);
$t114 = C5396::f5396(1150980, 4, 1150984, 94);
$t115 = C6877::f6877($t114, $l7, $l6);
$l5 = $t115;
} while (false);
C5648::f5648($l1, $l5);
} while (false);
$__astroCompiler_G0 = ($l2 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
