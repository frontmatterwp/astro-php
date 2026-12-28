<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4459 {
public static function f4459($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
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
$l8 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
$l9 = 0;
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l10 = ord($__astroCompiler_M[$t0]);
$t1 = $l0 + 553; $t2 = ((($l3) ? 5 : 1) | (($l4) ? 2 : 0)) | ($l10 & 248); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
C4199::f4199(($l8 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l8 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l11 = unpack('V', $__astroCompiler_M, $t3)[1];
C4202::f4202(($l8 + 16) & 0xFFFFFFFF, $l0, $l5, $l6);
$t4 = $l8 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l12 = unpack('V', $__astroCompiler_M, $t4)[1];
$l13 = 0;
do {
$t5 = $l0 + 552; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 1);
if ($t6) { break 1; }
$t7 = C4204::f4204($l0);
$l13 = $t7;
} while (false);
do {
do {
$t8 = (($l5 & 255) === 4);
if ($t8) { break 1; }
$t9 = $l0 + 296; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = (((ord($__astroCompiler_M[$t9])) & 255) !== 109);
if ($t10) { break 2; }
} while (false);
$t11 = C4196::f4196($l0);
$l9 = $t11;
} while (false);
$t12 = $l0 + 553; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 553; $t14 = ((ord($__astroCompiler_M[$t12])) & 248) | ($l10 & 7); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$l5 = $l5 & 255;
$l14 = 2;
do {
do {
do {
do {
do {
do {
$t15 = $l9;
if ($t15) { break 1; }
$t16 = $l0 + 552; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((((int)(($l5 !== 2))) & (ord($__astroCompiler_M[$t16]))) === 0);
if ($t17) { break 2; }
} while (false);
$l6 = 1;
do {
$l5 = (1 << ($l5 & 31)) & 0xFFFFFFFF;
$t18 = $l5 & 23;
if ($t18) { break 1; }
$t19 = (($l5 & 40) === 0);
if ($t19) { break 3; }
$l6 = 0;
$t20 = $l9;
if ($t20) { break 4; }
break 3;
} while (false);
$t21 = $l9;
if ($t21) { break 3; }
$l14 = 3;
break 2;
} while (false);
$t22 = $l0 + 548; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = C4601::f4601($l1, unpack('V', $__astroCompiler_M, $t22)[1]);
$t24 = C3535::f3535($l0, $t23);
$l0 = $t24;
break 3;
} while (false);
C4031::f4031($l0);
$l6 = $l14;
} while (false);
$t25 = $l7 + 16; if ($t25 < 0 || $t25 + 2 > $__astroCompiler_N) __oob($t25);
$l14 = (ord($__astroCompiler_M[$t25]) | (ord($__astroCompiler_M[$t25 + 1]) << 8));
do {
$t26 = (($l10 & 64) === 0);
if ($t26) { break 1; }
$t27 = ($l9 === 0);
if ($t27) { break 1; }
$t28 = (($l14 & 1) === 0);
if ($t28) { break 1; }
$t29 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C7109::f7109($l8, unpack('V', $__astroCompiler_M, $t29)[1]);
$t30 = $l8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l8 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = C4238::f4238(unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1]);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t32);
} while (false);
C3735::f3735($l0, $l7, 257, 1);
$t33 = $l0 + 548; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l0 + 544; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l10 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = C4424::f4424(($l8 + 16) & 0xFFFFFFFF, $l10);
$l15 = $t35;
do {
do {
$t36 = $l10 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l5 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l5 + 16; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l0 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l0 < 72);
if ($t38) { break 1; }
$l0 = (($l0 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t39 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = ($l0 < (unpack('V', $__astroCompiler_M, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l5 + 16; $t42 = $l0; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
$t43 = C7214::f7214($l10, 4, 72);
$l0 = $t43;
$t44 = ($l0 === 0);
if ($t44) { break 3; }
} while (false);
$t45 = $l0 + 4; $t46 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 68; $t50 = 0; if ($t49 < 0 || $t49 + 2 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255);
$t51 = $l0 + 66; $t52 = $l3; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l0 + 65; $t54 = $l4; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$t55 = $l0 + 64; $t56 = $l6; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
$t57 = $l0 + 56; $t58 = 4294967295; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l0 + 52; $t60 = $l9; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 48; $t62 = $l13; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 44; $t64 = $l12; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 40; $t66 = $l15; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 36; $t68 = $l11; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l2; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 8; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l2 + 8; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 16; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l2 + 16; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 24; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l2 + 24; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 32; $t80 = unpack('V', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 67; $t82 = $l14 & 1; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
} while (false);
$__astroCompiler_G0 = ($l8 + 48) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
