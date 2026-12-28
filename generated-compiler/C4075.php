<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4075 {
public static function f4075($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
do {
do {
do {
do {
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 129);
if ($t4) { break 1; }
C3985::f3985(($l7 + 32) & 0xFFFFFFFF, $l1);
do {
$t5 = $l7 + 40; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l9 = ord($__astroCompiler_M[$t5]);
$t6 = ($l9 === 108);
if ($t6) { break 1; }
$t7 = (($l9 & 254) === 162);
if ($t7) { break 1; }
$t8 = ($l9 === 166);
if ($t8) { break 1; }
$t9 = (((($l9 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t9) { break 1; }
$t10 = (((($l9 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t10) { break 3; }
} while (false);
C3604::f3604($l1);
$l9 = 1;
$t11 = $l5; $t12 = 1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l14 = unpack('P', $__astroCompiler_M, $t13)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$t14 = (($l10 & 255) === 166);
if ($t14) { break 11; }
$t15 = (((($l10 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t15) { break 11; }
$t16 = (((($l10 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t16) { break 3; }
break 11;
} while (false);
$l9 = 0;
$t17 = C3601::f3601($l1, 101);
$t18 = $t17;
if ($t18) { break 10; }
} while (false);
$t19 = $l1 + 296; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l14 = unpack('P', $__astroCompiler_M, $t19)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$l9 = 0;
$t20 = $l1 + 553; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = (ord($__astroCompiler_M[$t20])) & 16;
if ($t21) { break 2; }
} while (false);
$t22 = (($l10 & 255) === 108);
if ($t22) { break 5; }
} while (false);
do {
do {
do {
do {
$t23 = (($l10 & 254) === 162);
if ($t23) { break 1; }
$t24 = $l9;
if ($t24) { break 5; }
$t25 = $l1 + 552; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = (((ord($__astroCompiler_M[$t25])) & 1) === 0);
if ($t26) { break 5; }
do {
$t27 = (($l14 & 256) !== 0);
if ($t27) { break 1; }
$t28 = C3601::f3601($l1, 96);
$t29 = $t28;
if ($t29) { break 3; }
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l10 = ord($__astroCompiler_M[$t30]);
} while (false);
do {
$l9 = $l10 & 255;
$t31 = ($l9 === 107);
if ($t31) { break 1; }
$t32 = ($l9 !== 135);
if ($t32) { break 6; }
} while (false);
$t33 = C3643::f3643($l1);
$l11 = $t33;
$t34 = ($l11 === 0);
if ($t34) { break 5; }
$t35 = $l1 + 548; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l12 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l1 + 544; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l13 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l13 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l10 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l10 + 16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l9 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l9 < 24);
if ($t39) { break 3; }
$l9 = (($l9 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t40 = $l10; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ($l9 < (unpack('V', $__astroCompiler_M, $t40)[1]));
if ($t41) { break 3; }
$t42 = $l10 + 16; $t43 = $l9; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 4;
} while (false);
$l9 = 0;
$t44 = (($l3 & 255) === 38);
if ($t44) { break 5; }
$l10 = $l4;
break 6;
} while (false);
$t45 = $l1 + 548; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l11 = unpack('V', $__astroCompiler_M, $t45)[1];
do {
do {
$t46 = $l1 + 544; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l12 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l12 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l10 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l10 + 16; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l9 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l9 < 20);
if ($t49) { break 1; }
$l9 = (($l9 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t50 = $l10; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ($l9 < (unpack('V', $__astroCompiler_M, $t50)[1]));
if ($t51) { break 1; }
$t52 = $l10 + 16; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 2;
} while (false);
$t54 = C7214::f7214($l12, 4, 20);
$l9 = $t54;
$t55 = ($l9 === 0);
if ($t55) { break 8; }
} while (false);
$t56 = $l9 + 16; $t57 = 4294967295; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l9 + 12; $t59 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l9 + 8; $t61 = $l3; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255);
$t62 = $l9 + 4; $t63 = $l11; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l9; $t65 = $l2; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l3 = 37;
$l4 = $l9;
continue 10;
} while (false);
$t66 = C7214::f7214($l13, 4, 24);
$l9 = $t66;
$t67 = ($l9 === 0);
if ($t67) { break 6; }
} while (false);
$t68 = $l9 + 20; $t69 = 4294967295; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l9 + 16; $t71 = $l11; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l9 + 12; $t73 = $l4; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l9 + 8; $t75 = $l3; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255);
$t76 = $l9 + 4; $t77 = $l12; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l9; $t79 = $l2; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$l3 = 38;
$l4 = $l9;
continue 8;
} while (false);
$t80 = $l0 + 4; $t81 = $l4; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0; $t83 = $l3; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255);
$__astroCompiler_G0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t84 = $l4 + 16; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l9 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l4 + 12; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l10 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l4 + 8; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l3 = ord($__astroCompiler_M[$t86]);
} while (false);
$t87 = $l5; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
C4084::f4084(($l7 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l10, ord($__astroCompiler_M[$t87]), $l9);
$l3 = 26;
$t88 = $l7 + 28; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l4 = unpack('V', $__astroCompiler_M, $t88)[1];
continue 5;
} while (false);
$t89 = (($l3 & 255) !== 38);
if ($t89) { break 2; }
$t90 = $l1 + 548; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = C4154::f4154($l2, unpack('V', $__astroCompiler_M, $t90)[1]);
C3573::f3573($l8, $t91);
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4155::f4155(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l9);
$t92 = $l7 + 20; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l4 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l7 + 16; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$l3 = ord($__astroCompiler_M[$t93]);
continue 2;
} while (false);
do {
$t94 = (($l3 & 255) !== 38);
if ($t94) { break 1; }
$t95 = $l1 + 548; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = C4154::f4154($l2, unpack('V', $__astroCompiler_M, $t95)[1]);
C3573::f3573($l8, $t96);
} while (false);
C4156::f4156(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l9);
$t97 = $l7 + 12; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l4 = unpack('V', $__astroCompiler_M, $t97)[1];
$t98 = $l7 + 8; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$l3 = ord($__astroCompiler_M[$t98]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
