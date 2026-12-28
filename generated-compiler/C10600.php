<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10600 {
public static function f10600($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 112; $t1 = 255; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l2 + 8; $t3 = 4294967294; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l3 = ($l2 + 56) & 0xFFFFFFFF;
$l4 = 0;
$l5 = 4294967294;
$l6 = 255;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = ($l5 !== 4294967294);
if ($t4) { break 1; }
$t5 = $l1 + 5; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ord($__astroCompiler_M[$t5]);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l7 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l7 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l9 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l7 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('V', $__astroCompiler_M, $t9)[1];
C7453::f7453(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t10 = $l2 + 124; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 4294967294);
if ($t11) { break 1; }
$t12 = $l1 + 5; $t13 = $l5; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l5 + 28; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 24; $t18 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 20; $t20 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
do {
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) !== 4294967294);
if ($t22) { break 1; }
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l12 = unpack('P', $__astroCompiler_M, $t23)[1];
C8878::f8878(($l2 + 8) & 0xFFFFFFFF);
$t24 = $l2 + 8; $t25 = $l12; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$l5 = ($l12 & 0xFFFFFFFF);
$l4 = 1;
break 2;
} while (false);
C7455::f7455(($l2 + 16) & 0xFFFFFFFF);
$l5 = 4294967294;
} while (false);
do {
$t26 = (($l6 & 255) !== 255);
if ($t26) { break 1; }
C9070::f9070(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t27 = $l2 + 124; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) !== 4294967294);
if ($t28) { break 1; }
$t29 = $l2 + 128; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l6 = ord($__astroCompiler_M[$t29]);
$l4 = 1;
continue 3;
} while (false);
C7435::f7435(($l2 + 124) & 0xFFFFFFFF);
} while (false);
$t30 = $l2 + 112; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l10 = ord($__astroCompiler_M[$t30]);
$t31 = ($l10 !== 255);
if ($t31) { break 2; }
$t32 = $l1 + 5; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l8 = ord($__astroCompiler_M[$t32]);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l7 + 28; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l9 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l7 + 24; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l11 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l7 + 20; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l7 = unpack('V', $__astroCompiler_M, $t36)[1];
C7437::f7437(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t37 = $l2 + 124; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) === 4294967294);
if ($t38) { break 1; }
$t39 = $l1 + 5; $t40 = $l8; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$t41 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l8 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l8 + 28; $t43 = $l9; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l8 + 24; $t45 = $l11; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l8 + 20; $t47 = $l7; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 52) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
do {
$t48 = $l2 + 52; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ((unpack('V', $__astroCompiler_M, $t48)[1]) !== 4294967294);
if ($t49) { break 1; }
C8879::f8879(($l2 + 112) & 0xFFFFFFFF);
$t50 = $l3 + 8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l2 + 120; $t52 = unpack('V', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l3; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l2 + 112; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$l4 = 1;
continue 2;
} while (false);
break;
}
C7439::f7439(($l2 + 52) & 0xFFFFFFFF);
} while (false);
do {
do {
$t56 = $l4 & 1;
if ($t56) { break 1; }
C7511::f7511($l2, $l1);
$t57 = $l2; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 28; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l0; $t61 = 26; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C8878::f8878(($l2 + 8) & 0xFFFFFFFF);
C8879::f8879(($l2 + 112) & 0xFFFFFFFF);
break 2;
} while (false);
$t62 = $l2 + 8; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l2 + 16; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l2 + 124; $t66 = 50; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l1 = 0;
$l7 = ((($l6 & 255) === 255)) ? 0 : $l6;
C10445::f10445(($l2 + 88) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF);
do {
$t67 = ($l10 === 255);
if ($t67) { break 1; }
$t68 = $l2 + 120; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 103; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l2 + 113; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l2 + 96; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$l1 = $l10;
} while (false);
$t74 = $l2 + 88; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$l12 = unpack('P', $__astroCompiler_M, $t74)[1];
$t75 = $l0 + 12; $t76 = $l1; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
$t77 = $l0 + 4; $t78 = $l12; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l2 + 96; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 13; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l2 + 103; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 20; $t84 = unpack('V', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 24; $t86 = $l7; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
$t87 = $l0; $t88 = 4294967294; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
