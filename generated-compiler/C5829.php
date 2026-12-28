<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5829 {
public static function f5829($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 44; $t2 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
$l6 = ($l0 + 16) & 0xFFFFFFFF;
$t3 = C5305::f5305($l6, ($l4 + 44) & 0xFFFFFFFF);
$l7 = $t3;
$t4 = ($l7 === 0);
if ($t4) { break 1; }
$t5 = $l7; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l8 = ord($__astroCompiler_M[$t5]);
break 2;
} while (false);
$l8 = 1;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l1 = ord($__astroCompiler_M[$t6]);
$t7 = ($l1 + 4294967261) & 0xFFFFFFFF;
if ($t7 === 0) { break 8; } elseif ($t7 === 1) { break 8; } elseif ($t7 === 2) { break 5; } elseif ($t7 === 3) { break 2; } elseif ($t7 === 4) { break 9; } elseif ($t7 === 5) { break 8; } else { break 1; }
} while (false);
$t8 = ($l1 + 4294967230) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 3; } else { break 8; }
} while (false);
$t9 = C5828::f5828($l0, $l5, $l2, $l3);
$l8 = $t9 & 255;
break 7;
} while (false);
$t10 = $l5 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l8 = (int)(((ord($__astroCompiler_M[$t10])) !== 66));
break 6;
} while (false);
$t11 = $l5 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l1 = ord($__astroCompiler_M[$t11]);
$t12 = ($l1 === 31);
if ($t12) { break 2; }
$t13 = ($l1 !== 38);
if ($t13) { break 3; }
$t14 = $l5 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C5828::f5828($l0, unpack('V', $__astroCompiler_M, $t14)[1], $l2, $l3);
$l8 = $t15 & 255;
break 5;
} while (false);
$t16 = $l5 + 72; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l8 = ((ord($__astroCompiler_M[$t16])) + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$t17 = $l5 + 60; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) !== 2);
if ($t18) { break 3; }
C5931::f5931(($l4 + 32) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$l9 = ($l0 + 204) & 0xFFFFFFFF;
$t19 = $l4 + 32; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l10 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l4 + 36; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l11 = ($l10 + (__mul32((unpack('V', $__astroCompiler_M, $t20)[1]), 88))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l10 === $l11);
if ($t21) { break 3; }
$l8 = 1;
$t22 = $l10 + 8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) !== 1);
if ($t23) { break 4; }
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l3 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l10 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l4 + 56; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l10 + 20; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l4 + 48; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
C3928::f3928(($l4 + 24) & 0xFFFFFFFF, $l1, 4, 4);
$t32 = $l4 + 72; $t33 = 0; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l4 + 28; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l12 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l4 + 68; $t36 = $l12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l4 + 24; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l4 + 64; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
$t40 = ($l1 === 0);
if ($t40) { break 1; }
do {
$l13 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t41 = ($l13 === 0);
if ($t41) { break 1; }
__copy($__astroCompiler_M, $l12, $l7, $l13);
} while (false);
$t42 = $l4 + 72; $t43 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
$l10 = ($l10 + 88) & 0xFFFFFFFF;
$l14 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t44 = $l4 + 79; $t45 = 0; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t46 = $l4 + 68; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l7 = unpack('V', $__astroCompiler_M, $t46)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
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
do {
do {
do {
do {
$t47 = ($l1 === 0);
if ($t47) { break 1; }
do {
$t48 = $l7; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l12 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l12; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l13 = ord($__astroCompiler_M[$t49]);
$t50 = ($l13 + 4294967264) & 0xFFFFFFFF;
if ($t50 === 0) { break 3; } elseif ($t50 === 1) { break 4; } elseif ($t50 === 2) { break 4; } elseif ($t50 === 3) { break 4; } elseif ($t50 === 4) { break 4; } elseif ($t50 === 5) { break 4; } elseif ($t50 === 6) { break 4; } elseif ($t50 === 7) { break 4; } elseif ($t50 === 8) { break 4; } else { break 1; }
} while (false);
$t51 = ($l13 + 4294967230) & 0xFFFFFFFF;
if ($t51 === 0) { break 4; } elseif ($t51 === 1) { break 5; } else { break 13; }
} while (false);
$t52 = $l4 + 92; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l4 + 80; $t55 = $l14; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0 + 220; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l4 + 84; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
C5656::f5656(($l4 + 16) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t59 = $l4 + 16; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l14 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = ($l14 === 0);
if ($t60) { break 10; }
$t61 = $l4 + 20; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l1 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l4 + 72; $t63 = 0; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 4; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l7 = unpack('V', $__astroCompiler_M, $t64)[1];
do {
do {
$t65 = $l1; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$l1 = ord($__astroCompiler_M[$t65]);
$t66 = $l1;
if ($t66) { break 1; }
$l1 = 68;
break 2;
} while (false);
do {
do {
$t67 = ($l1 === 40);
if ($t67) { break 1; }
$t68 = ($l1 === 165);
if ($t68) { break 2; }
C11753::f11753(1148776, 40, 1153216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 8;
break 2;
} while (false);
$l1 = 24;
} while (false);
C5931::f5931(($l4 + 8) & 0xFFFFFFFF, ($l7 + $l1) & 0xFFFFFFFF);
$t69 = $l4 + 8; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l1 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l4 + 12; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C5380::f5380(($l4 + 64) & 0xFFFFFFFF, $l1, ($l1 + (((unpack('V', $__astroCompiler_M, $t70)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t71 = $l4 + 72; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l1 = unpack('V', $__astroCompiler_M, $t71)[1];
continue 16;
} while (false);
$t72 = $l12 + 4; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l12 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l4 + 84; $t74 = ($l4 + 79) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l4 + 80; $t76 = ($l4 + 48) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
C5659::f5659($l12, ($l4 + 80) & 0xFFFFFFFF);
break 11;
} while (false);
$t77 = C5468::f5468($l12);
$t78 = C6194::f6194($t77);
$l12 = $t78;
$t79 = ($l12 === 0);
if ($t79) { break 10; }
$t80 = C5662::f5662(($l12 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t81 = ($t80 === 0);
if ($t81) { break 10; }
break 9;
} while (false);
$t82 = $l12 + 4; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l12 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l12 + 8; if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$t84 = ((ord($__astroCompiler_M[$t83])) + 4294967232) & 0xFFFFFFFF;
if ($t84 === 0) { break 2; } elseif ($t84 === 1) { break 3; } elseif ($t84 === 2) { break 4; } else { break 9; }
} while (false);
$t85 = $l12 + 4; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l12 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l12 + 8; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$t87 = ((ord($__astroCompiler_M[$t86])) + 4294967265) & 0xFFFFFFFF;
if ($t87 === 0) { break 9; } elseif ($t87 === 1) { break 4; } else { break 5; }
} while (false);
$t88 = $l12 + 12; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l12 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = $l12 + 16; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = ((unpack('V', $__astroCompiler_M, $t89)[1]) === 0);
if ($t90) { break 7; }
$t91 = C5662::f5662(($l12 + 16) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t92 = $t91;
if ($t92) { break 6; }
break 7;
} while (false);
$t93 = $l12 + 12; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l12 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l12 + 32; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$t95 = ((unpack('V', $__astroCompiler_M, $t94)[1]) === 0);
if ($t95) { break 6; }
$t96 = C5662::f5662(($l12 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t97 = $t96;
if ($t97) { break 5; }
break 6;
} while (false);
$t98 = $l12 + 12; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = C5662::f5662(((unpack('V', $__astroCompiler_M, $t98)[1]) + 16) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t100 = $t99;
if ($t100) { break 4; }
break 5;
} while (false);
$t101 = $l12 + 12; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l12 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = $l4 + 84; $t103 = ($l4 + 79) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l4 + 80; $t105 = ($l4 + 48) & 0xFFFFFFFF; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
C5660::f5660($l12, ($l4 + 80) & 0xFFFFFFFF);
break 4;
} while (false);
$t106 = C6194::f6194(($l12 + 8) & 0xFFFFFFFF);
$l12 = $t106;
$t107 = ($l12 === 0);
if ($t107) { break 3; }
$t108 = C5662::f5662(($l12 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t109 = $t108;
if ($t109) { break 2; }
break 3;
} while (false);
C869::f869(($l4 + 64) & 0xFFFFFFFF);
break 10;
} while (false);
$t110 = $l4 + 79; $t111 = 1; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255);
} while (false);
$t112 = $l4 + 79; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$t113 = ord($__astroCompiler_M[$t112]);
if ($t113) { break 3; }
} while (false);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$l8 = 1;
do {
$t114 = $l7; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l1 = unpack('V', $__astroCompiler_M, $t114)[1];
$t115 = $l1; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$t116 = ((ord($__astroCompiler_M[$t115])) === 40);
if ($t116) { break 1; }
$t117 = $l4 + 88; $t118 = 0; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l4 + 80; $t120 = 17179869184; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
$t121 = C5829::f5829($l0, $l1, $l14, ($l4 + 80) & 0xFFFFFFFF);
$l8 = $t121 & 255;
C869::f869(($l4 + 80) & 0xFFFFFFFF);
} while (false);
C869::f869(($l4 + 64) & 0xFFFFFFFF);
$t122 = $l8;
if ($t122) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = (int)(((($l1 + 4294967259) & 0xFFFFFFFF) < 4294967294));
break 2;
} while (false);
$l8 = 0;
} while (false);
$t123 = C5767::f5767($l6, $l5, $l8);
} while (false);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
return $l8;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
