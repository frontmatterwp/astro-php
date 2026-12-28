<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C857 {
public static function f857($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 64; $t1 = 4294967295; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = ($l5 < $l2);
if ($t2) { break 1; }
do {
do {
$t3 = $l3 + 64; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 4294967295);
if ($t4) { break 1; }
$t5 = $l3 + 72; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 88; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 64; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 80; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
C665::f665(($l3 + 56) & 0xFFFFFFFF, $l4, $l1, $l2, 1093604);
$t11 = $l3 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 60; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C117::f117(($l3 + 80) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l3 + 88; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('V', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 80; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
break 2;
} while (false);
$t19 = $l0 + 8; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
do {
do {
do {
do {
$t25 = (($l1 + $l5) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l6 = ord($__astroCompiler_M[$t25]);
$t26 = ($l6 === 92);
if ($t26) { break 1; }
$l7 = 1093496;
do {
do {
$t27 = ($l6 + 4294967286) & 0xFFFFFFFF;
if ($t27 === 0) { break 5; } elseif ($t27 === 1) { break 2; } elseif ($t27 === 2) { break 2; } elseif ($t27 === 3) { break 8; } else { break 1; }
} while (false);
$t28 = ($l6 === 34);
if ($t28) { break 3; }
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 7;
} while (false);
$l6 = 1;
$l8 = ($l5 + 1) & 0xFFFFFFFF;
C665::f665(($l3 + 48) & 0xFFFFFFFF, $l8, $l1, $l2, 1093620);
$t29 = $l3 + 48; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l9 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l3 + 52; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l10 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l3 + 84; $t32 = ($l9 + $l10) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 80; $t34 = $l9; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l7 = 1093490;
$t35 = C743::f743(($l3 + 80) & 0xFFFFFFFF);
$l11 = $t35;
$l12 = ($l11 + 4294967204) & 0xFFFFFFFF;
$t36 = ($l12 > 28);
if ($t36) { break 3; }
$t37 = ((1 << ($l12 & 31)) & 0xFFFFFFFF) & 88343633;
if ($t37) { break 4; }
do {
$t38 = ($l12 === 25);
if ($t38) { break 1; }
$t39 = ($l12 !== 28);
if ($t39) { break 4; }
C972::f972(($l3 + 40) & 0xFFFFFFFF, 1, 3, $l9, $l10);
$t40 = $l3 + 40; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l9 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l9 === 0);
if ($t41) { break 6; }
$l6 = 3;
$t42 = $l3 + 44; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = C973::f973($l9, unpack('V', $__astroCompiler_M, $t42)[1]);
$t44 = $t43;
if ($t44) { break 5; }
break 6;
} while (false);
C974::f974(($l3 + 32) & 0xFFFFFFFF, 1, $l9, $l10);
$t45 = $l3 + 32; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l9 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = ($l9 === 0);
if ($t46) { break 5; }
$t47 = $l3 + 36; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l11 = unpack('V', $__astroCompiler_M, $t47)[1];
C7209::f7209(($l3 + 24) & 0xFFFFFFFF, $l9, $l11, 123);
do {
$t48 = $l3 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l6 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l6 === 0);
if ($t49) { break 1; }
$t50 = $l3 + 28; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l9 = unpack('V', $__astroCompiler_M, $t50)[1];
C86::f86(($l3 + 16) & 0xFFFFFFFF, $l6, $l9, 125);
$t51 = $l3 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = (((unpack('V', $__astroCompiler_M, $t51)[1]) & 1) === 0);
if ($t52) { break 6; }
$t53 = $l3 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l11 = unpack('V', $__astroCompiler_M, $t53)[1];
C975::f975(($l3 + 8) & 0xFFFFFFFF, $l11, $l6, $l9);
$t54 = $l3 + 8; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l6 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = ($l6 === 0);
if ($t55) { break 6; }
$t56 = $l3 + 12; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l9 = unpack('V', $__astroCompiler_M, $t56)[1];
C853::f853(($l3 + 80) & 0xFFFFFFFF, $l6, $l9, 16);
$t57 = $l3 + 84; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l10 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l3 + 80; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$l12 = ord($__astroCompiler_M[$t58]);
$t59 = C973::f973($l6, $l9);
$t60 = ($t59 === 0);
if ($t60) { break 6; }
$t61 = $l12 & 1;
if ($t61) { break 6; }
$t62 = ($l10 >= 1114112);
if ($t62) { break 6; }
$l6 = ($l11 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
do {
do {
$t63 = ($l11 > 4);
if ($t63) { break 1; }
$t64 = ($l11 === 4);
if ($t64) { break 2; }
break 7;
} while (false);
$t65 = $l9 + 4; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$t66 = (__s32((__s8_32(ord($__astroCompiler_M[$t65])))) <= __s32(4294967231));
if ($t66) { break 6; }
} while (false);
$l6 = 4;
$t67 = C973::f973($l9, 4);
$t68 = ($t67 === 0);
if ($t68) { break 5; }
break 4;
} while (false);
$l7 = 1093492;
break 4;
} while (false);
$l7 = 1093494;
break 3;
} while (false);
do {
do {
do {
$t69 = ($l11 + 4294967286) & 0xFFFFFFFF;
if ($t69 === 0) { break 2; } elseif ($t69 === 1) { break 5; } elseif ($t69 === 2) { break 5; } elseif ($t69 === 3) { break 3; } else { break 1; }
} while (false);
$t70 = ((($l11 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t70) { break 1; }
$t71 = ($l11 === 34);
if ($t71) { break 3; }
$t72 = ($l11 === 39);
if ($t72) { break 3; }
$t73 = ($l11 !== 48);
if ($t73) { break 4; }
$t74 = ($l10 < 2);
if ($t74) { break 3; }
$t75 = $l9 + 1; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$t76 = (((((ord($__astroCompiler_M[$t75])) + 4294967238) & 0xFFFFFFFF) & 255) < 246);
if ($t76) { break 3; }
break 4;
} while (false);
$t77 = ($l11 < 128);
if ($t77) { break 2; }
$l6 = (($l11 < 2048)) ? 2 : 3;
break 2;
} while (false);
$t78 = ($l10 < 2);
if ($t78) { break 1; }
$t79 = $l9 + 1; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$l6 = (((ord($__astroCompiler_M[$t79])) === 10)) ? 2 : 1;
} while (false);
$l5 = ($l8 + $l6) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t80 = $l3 + 64; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = ((unpack('V', $__astroCompiler_M, $t80)[1]) !== 4294967295);
if ($t81) { break 1; }
C767::f767(($l3 + 80) & 0xFFFFFFFF, $l2);
$t82 = $l3 + 88; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l3 + 72; $t84 = unpack('V', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 80; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l3 + 64; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
} while (false);
C691::f691($l3, $l1, $l2, $l4, $l5, 1093636);
$t88 = $l3; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l3 + 4; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
C117::f117(($l3 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t88)[1], unpack('V', $__astroCompiler_M, $t89)[1]);
C117::f117(($l3 + 64) & 0xFFFFFFFF, $l7, 2);
$l4 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
