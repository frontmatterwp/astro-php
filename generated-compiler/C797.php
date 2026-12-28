<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C797 {
public static function f797($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === $l3);
if ($t3) { break 2; }
} while (false);
$t4 = $l0 + 124; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$l6 = (($l3 < $l5)) ? $l3 : $l5;
$t5 = $l4 + 32; $t6 = $l6; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
C763::f763(($l4 + 24) & 0xFFFFFFFF, $l7, $l8, ($l4 + 32) & 0xFFFFFFFF);
do {
do {
do {
$t9 = $l4 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = ((unpack('V', $__astroCompiler_M, $t10)[1]) & 1) ? (($l3 - ((int)(($l3 !== 0)))) & 0xFFFFFFFF) : $l3;
$t11 = ($l9 >= $l8);
if ($t11) { break 1; }
do {
$t12 = (($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l6 < $l3);
if ($t13) { break 1; }
$t14 = $l0 + 120; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 40; $t16 = ($l8 + $l6) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 36; $t18 = ($l8 + $l3) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
do {
do {
$t19 = C670::f670(($l4 + 36) & 0xFFFFFFFF);
$t20 = $t19;
if ($t20) { break 1; }
C691::f691(($l4 + 16) & 0xFFFFFFFF, $l8, $l5, $l3, $l6, 1084192);
$t21 = $l4 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l4 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l4 + 44; $t24 = 0; if ($t23 < 0 || $t23 + 2 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255);
$t25 = $l4 + 40; $t26 = ($l3 + $l5) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 36; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = C798::f798(($l4 + 36) & 0xFFFFFFFF);
$l10 = $t29;
break 2;
} while (false);
$l10 = ($l6 - $l3) & 0xFFFFFFFF;
} while (false);
do {
$t30 = $l0 + 132; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l3 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l3 < $l2);
if ($t31) { break 1; }
$t32 = $l0 + 140; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l3 = unpack('V', $__astroCompiler_M, $t32)[1];
break 5;
} while (false);
C799::f799(($l4 + 8) & 0xFFFFFFFF, $l3, $l1, $l2, 1084208);
$l3 = 0;
$t33 = $l4 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l8 = unpack('V', $__astroCompiler_M, $t34)[1];
$l7 = 0;
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t35 = ($l3 < $l1);
if ($t35) { break 1; }
do {
$t36 = (($l7 & 1) === 0);
if ($t36) { break 1; }
$t37 = $l0 + 136; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 136; $t39 = ((unpack('V', $__astroCompiler_M, $t37)[1]) + $l5) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C799::f799($l4, ($l11 + 1) & 0xFFFFFFFF, $l8, $l1, 1084224);
$t40 = $l4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l5 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l3 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 40; $t43 = ($l5 + $l3) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 36; $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = C670::f670(($l4 + 36) & 0xFFFFFFFF);
$t47 = $t46;
if ($t47) { break 6; }
C11771::f11771(($l4 + 36) & 0xFFFFFFFF, $l5, $l3);
$t48 = $l4 + 40; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l5 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l4 + 44; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l1 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l4 + 36; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l3 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l4 + 44; $t52 = 0; if ($t51 < 0 || $t51 + 2 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255);
$l5 = ($l3) ? 1 : $l5;
$t53 = $l4 + 36; $t54 = $l5; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l4 + 40; $t56 = ($l5 + (($l3) ? 0 : $l1)) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = C798::f798(($l4 + 36) & 0xFFFFFFFF);
$l3 = $t57;
break 6;
} while (false);
$t58 = $l4 + 36; $t59 = $l8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l4 + 40; $t61 = ($l8 + $l1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
do {
$t62 = C670::f670(($l4 + 36) & 0xFFFFFFFF);
$t63 = $t62;
if ($t63) { break 1; }
C11771::f11771(($l4 + 36) & 0xFFFFFFFF, $l8, $l1);
$t64 = $l4 + 40; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l5 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l4 + 44; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l1 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l4 + 36; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l3 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l4 + 44; $t68 = 0; if ($t67 < 0 || $t67 + 2 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255);
$l5 = ($l3) ? 1 : $l5;
$t69 = $l4 + 36; $t70 = $l5; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l4 + 40; $t72 = ($l5 + (($l3) ? 0 : $l1)) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0 + 140; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = unpack('V', $__astroCompiler_M, $t73)[1];
$t75 = C798::f798(($l4 + 36) & 0xFFFFFFFF);
$l3 = ($t74 + $t75) & 0xFFFFFFFF;
break 6;
} while (false);
$t76 = $l0 + 140; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l3 = ((unpack('V', $__astroCompiler_M, $t76)[1]) + $l1) & 0xFFFFFFFF;
break 5;
} while (false);
do {
do {
do {
do {
$t77 = (($l8 + $l3) & 0xFFFFFFFF); if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = ((ord($__astroCompiler_M[$t77])) + 4294967286) & 0xFFFFFFFF;
if ($t78 === 0) { break 1; } elseif ($t78 === 1) { break 4; } elseif ($t78 === 2) { break 4; } elseif ($t78 === 3) { break 2; } else { break 4; }
} while (false);
$l7 = 1;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = 1;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l11 = ($l3 + 1) & 0xFFFFFFFF;
$t79 = ($l11 >= $l1);
if ($t79) { break 1; }
$t80 = (($l8 + $l11) & 0xFFFFFFFF); if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$l11 = (((ord($__astroCompiler_M[$t80])) === 10)) ? $l11 : $l3;
$l3 = $l11;
break 2;
} while (false);
$l11 = $l3;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l3, $l6, $l5, 1084176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l9, $l8, 1084160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = $l0 + 140; $t82 = $l3; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
} while (false);
$t83 = $l0 + 132; $t84 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 136; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 128; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
C5122::f5122(($l0 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t85)[1], $l3, $l9, $l10, 1, unpack('V', $__astroCompiler_M, $t86)[1], 0, $l3);
$t87 = $l0 + 4; $t88 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0; $t90 = 1; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
