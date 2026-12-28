<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2926 {
public static function f2926($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C6306::f6306(($l5 + 112) & 0xFFFFFFFF, $l3);
$t0 = $l5 + 116; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l5 + 112; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
C2930::f2930(($l5 + 104) & 0xFFFFFFFF, $l3, $l4);
$t2 = $l5 + 108; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l5 + 124; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l5 + 104; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l5 + 120; $t7 = ord($__astroCompiler_M[$t5]); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
C2931::f2931(($l5 + 96) & 0xFFFFFFFF, $l1, ($l5 + 120) & 0xFFFFFFFF, $l4);
do {
do {
$t8 = $l5 + 96; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l8 = ord($__astroCompiler_M[$t8]);
$t9 = ($l8 === 255);
if ($t9) { break 1; }
$t10 = $l5 + 100; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 2; }
$t12 = $l4 + 352; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l5 + 120; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l5 + 124; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C2771::f2771(unpack('V', $__astroCompiler_M, $t12)[1], 6, ord($__astroCompiler_M[$t13]), unpack('V', $__astroCompiler_M, $t14)[1]);
$t16 = $l5 + 124; $t17 = $t15; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 120; $t19 = 28; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
break 2;
} while (false);
C11769::f11769(1096329, 355, 1096508);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t20 = $l4 + 340; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = (unpack('V', $__astroCompiler_M, $t20)[1]); if ($t21 < 0 || $t21 + 2 > $__astroCompiler_N) __oob($t21);
$t22 = (((ord($__astroCompiler_M[$t21]) | (ord($__astroCompiler_M[$t21 + 1]) << 8))) === 55);
if ($t22) { break 1; }
$t23 = $l5 + 124; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l10 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l5 + 120; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l3 = ord($__astroCompiler_M[$t24]);
break 2;
} while (false);
C2724::f2724(($l5 + 88) & 0xFFFFFFFF, $l4, 1);
$t25 = $l5 + 124; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l5 + 120; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l3 = ord($__astroCompiler_M[$t26]);
$t27 = $l5 + 88; if ($t27 < 0 || $t27 + 2 > $__astroCompiler_N) __oob($t27);
$t28 = (((ord($__astroCompiler_M[$t27]) | (ord($__astroCompiler_M[$t27 + 1]) << 8))) !== 19);
if ($t28) { break 1; }
$t29 = $l5 + 132; $t30 = $l10; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l5 + 128; $t32 = $l3; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
do {
do {
do {
$t33 = (($l3 & 255) < 48);
if ($t33) { break 1; }
$t34 = C6157::f6157(($l5 + 128) & 0xFFFFFFFF);
$t35 = C6182::f6182($t34);
$l10 = $t35;
$t36 = $l4 + 212; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ord($__astroCompiler_M[$t36]);
if ($t37) { break 2; }
$l3 = 7;
do {
$t38 = $l10; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = ((ord($__astroCompiler_M[$t38])) !== 7);
if ($t39) { break 1; }
$t40 = $l10 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C1090::f1090(($l5 + 152) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t40)[1], $l4);
C1087::f1087(($l5 + 56) & 0xFFFFFFFF, ($l5 + 152) & 0xFFFFFFFF, $l4);
$t41 = $l5 + 60; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l10 = unpack('V', $__astroCompiler_M, $t41)[1];
break 4;
} while (false);
C1314::f1314(($l5 + 152) & 0xFFFFFFFF, $l10, $l4);
C1069::f1069(($l5 + 80) & 0xFFFFFFFF, ($l5 + 152) & 0xFFFFFFFF, $l4);
$t42 = $l5 + 84; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l11 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l4 + 352; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C2616::f2616(($l5 + 72) & 0xFFFFFFFF, $l10, unpack('V', $__astroCompiler_M, $t43)[1]);
$t44 = $l5 + 72; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = $l5 + 76; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = C2924::f2924($l11, ord($__astroCompiler_M[$t44]), unpack('V', $__astroCompiler_M, $t45)[1], $l4);
$t47 = $l10 + 4; $t48 = $t46; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l10; $t50 = 12; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
C1075::f1075(($l5 + 64) & 0xFFFFFFFF, ($l5 + 152) & 0xFFFFFFFF, $l4);
$t51 = $l5 + 68; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l10 = unpack('V', $__astroCompiler_M, $t51)[1];
break 3;
} while (false);
C2918::f2918(($l5 + 40) & 0xFFFFFFFF, $l1, $l4);
$t52 = $l5 + 44; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l10 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l5 + 40; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$l3 = ord($__astroCompiler_M[$t53]);
break 2;
} while (false);
$t54 = $l4 + 352; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
C6234::f6234(($l5 + 48) & 0xFFFFFFFF, $l10, unpack('V', $__astroCompiler_M, $t54)[1]);
$t55 = $l5 + 52; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l10 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l5 + 48; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l3 = ord($__astroCompiler_M[$t56]);
} while (false);
$t57 = $l4 + 352; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
C1154::f1154(($l5 + 136) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t57)[1], $l3, $l10);
$t58 = C1098::f1098(1098456, 4);
$l3 = $t58;
$t59 = $l5 + 172; $t60 = 4294967295; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l5 + 168; $t62 = $l3; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l5 + 164; $t64 = 4; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l5 + 160; $t66 = 1098456; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l5 + 152; $t68 = 0; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l4 + 352; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l5 + 128; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$t71 = $l5 + 132; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
C2472::f2472(($l5 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t69)[1], 0, 0, ord($__astroCompiler_M[$t70]), unpack('V', $__astroCompiler_M, $t71)[1], ($l5 + 152) & 0xFFFFFFFF, 0);
$t72 = $l4 + 352; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l5 + 36; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
C1096::f1096(($l5 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t72)[1], 0, 0, 49, unpack('V', $__astroCompiler_M, $t73)[1], ($l5 + 136) & 0xFFFFFFFF);
$l3 = 15;
$t74 = $l5 + 120; $t75 = 15; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255);
$t76 = $l5 + 28; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l10 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l5 + 124; $t78 = $l10; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
} while (false);
$l11 = 0;
$t79 = $l1; $t80 = 0; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l1 + 20; $t82 = 0; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l4 + 352; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l4 = unpack('V', $__astroCompiler_M, $t83)[1];
do {
do {
$t84 = $l2;
if ($t84) { break 1; }
C1159::f1159(($l5 + 16) & 0xFFFFFFFF, $l4);
$l11 = 28;
$t85 = $l5 + 20; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l1 = unpack('V', $__astroCompiler_M, $t85)[1];
break 2;
} while (false);
C2785::f2785(($l5 + 8) & 0xFFFFFFFF, $l4, 0, 0, 1);
$t86 = $l5 + 12; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l1 = unpack('V', $__astroCompiler_M, $t86)[1];
} while (false);
C2781::f2781($l5, $l4, $l7, $l6, $l8, $l9, $l11, $l1, $l3, $l10);
$t87 = $l5; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$l4 = ord($__astroCompiler_M[$t87]);
$t88 = $l5 + 4; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 4; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0; $t92 = $l4; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
$__astroCompiler_G0 = ($l5 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
