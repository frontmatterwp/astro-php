<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4442 {
public static function f4442($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C4249::f4249(($l4 + 20) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l4 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 20; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l7 = ord($__astroCompiler_M[$t2]);
C4202::f4202(($l4 + 32) & 0xFFFFFFFF, $l1, 3, 3);
$t3 = $l4 + 60; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C4204::f4204($l1);
$l9 = $t4;
C4423::f4423($l1);
do {
$t5 = $l4 + 32; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 1);
if ($t6) { break 1; }
$t7 = $l4 + 36; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l4 + 40; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C4443::f4443(unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t9);
} while (false);
do {
do {
do {
do {
$t10 = $l3 & 255;
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } else { break 4; }
} while (false);
$t11 = C2729::f2729(($l8 + 8) & 0xFFFFFFFF);
$t12 = $t11;
if ($t12) { break 3; }
$t13 = $l8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l8 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C4215::f4215(unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
$l10 = $t15;
break 2;
} while (false);
do {
$t16 = ($l9 === 0);
if ($t16) { break 1; }
$t17 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l9 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C4444::f4444(unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
do {
$t20 = $l8 + 24; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l10 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l10 === 0);
if ($t21) { break 1; }
$t22 = $l10; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l10 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C4217::f4217(unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t24);
} while (false);
do {
$t25 = $l8 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l10 !== 1);
if ($t26) { break 1; }
C5931::f5931(($l4 + 8) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF);
$t27 = $l4 + 12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) === 0);
if ($t28) { break 3; }
$t29 = $l4 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l10 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l10 === 0);
if ($t30) { break 3; }
$t31 = $l10 + 44; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) !== 1);
if ($t32) { break 3; }
$t33 = $l10; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l10 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C4445::f4445(unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1]);
$l10 = $t35;
break 2;
} while (false);
$t36 = $l8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l8 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = C4218::f4218(unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1], $l10);
$l10 = $t38;
} while (false);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $l10);
} while (false);
$t39 = $l1 + 548; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l11 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l1 + 544; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l12 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = C4424::f4424(($l4 + 32) & 0xFFFFFFFF, $l12);
$l13 = $t41;
do {
do {
do {
$t42 = $l12 + 8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l10 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l10 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l1 < 44);
if ($t44) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t45 = $l10; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = ($l1 < (unpack('V', $__astroCompiler_M, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l10 + 16; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
$t49 = C7214::f7214($l12, 4, 44);
$l1 = $t49;
$t50 = ($l1 === 0);
if ($t50) { break 2; }
} while (false);
$t51 = $l1 + 42; $t52 = $l3; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l1 + 41; $t54 = 0; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$t55 = $l1 + 40; $t56 = $l5; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
$t57 = $l1 + 32; $t58 = 4294967295; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l1 + 28; $t60 = $l9; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1 + 24; $t62 = $l8; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 20; $t64 = $l13; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 16; $t66 = 0; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 12; $t68 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 8; $t70 = $l7; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$t71 = $l1 + 4; $t72 = $l11; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1; $t74 = $l2; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0 + 4; $t76 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0; $t78 = 4; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
