<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2688 {
public static function f2688($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l6 + 52; $t3 = $l5; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 56; $t5 = ($l6 + 52) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C1010::f1010(($l6 + 72) & 0xFFFFFFFF, $l1, $l2);
C3355::f3355(($l6 + 60) & 0xFFFFFFFF, ($l6 + 72) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t6 = $l6 + 68; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l2 === 0);
if ($t7) { break 1; }
$l7 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t8 = $l6 + 64; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$l8 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = C716::f716($l5, $l9, 1096124, 4);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = C716::f716($l5, $l9, 1096114, 6);
$t14 = $t13;
if ($t14) { break 4; }
$t15 = C2986::f2986($l5, $l9);
$t16 = $t15;
if ($t16) { break 8; }
$t17 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C7071::f7071(unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
$t20 = ($t19 === 0);
if ($t20) { break 8; }
$l1 = ((($l2 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l1 === 0);
if ($t21) { break 3; }
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t22 = $l8 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l2 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t24 = C7071::f7071($l5, $l2);
$t25 = $t24;
if ($t25) { continue 1; }
break 9;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ((($l2 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l1 = $l8;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t26 = ($l2 === 0);
if ($t26) { break 3; }
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l5 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l9 = unpack('V', $__astroCompiler_M, $t28)[1];
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t29 = C7071::f7071($l9, $l5);
$t30 = $t29;
if ($t30) { continue 1; }
break 8;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l6 + 64; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
do {
do {
do {
$t32 = $l6 + 68; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t33 === 0) { break 2; } elseif ($t33 === 1) { break 1; } else { break 3; }
} while (false);
$t34 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l6 + 52; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C2474::f2474(($l6 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1]);
$t37 = $l6 + 20; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l2 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l6 + 16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l5 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l1 + 8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l1 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l6 + 52; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C2474::f2474(($l6 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1]);
$l1 = 0;
$t42 = $l6 + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l9 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l6 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l8 = unpack('V', $__astroCompiler_M, $t43)[1];
break 9;
} while (false);
$t44 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l6 + 52; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
C2474::f2474(($l6 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t44)[1], unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1]);
$l1 = 1;
$t47 = $l6 + 28; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l2 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l6 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l5 = unpack('V', $__astroCompiler_M, $t48)[1];
break 8;
} while (false);
C2662::f2662(($l6 + 72) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l1, $l2);
$t49 = $l6 + 80; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l8 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l6 + 76; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l2 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l6 + 72; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l5 = unpack('V', $__astroCompiler_M, $t51)[1];
$l1 = 2;
break 7;
} while (false);
C2662::f2662(($l6 + 36) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l8, $l7);
$l1 = 3;
break 4;
} while (false);
$t52 = $l7;
if ($t52) { break 2; }
break 4;
} while (false);
C11753::f11753(1094512, 40, 1100724);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l1 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l1 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = C716::f716(unpack('V', $__astroCompiler_M, $t53)[1], unpack('V', $__astroCompiler_M, $t54)[1], 1096120, 4);
$t56 = ($t55 === 0);
if ($t56) { break 2; }
$l8 = ($l2 + 4294967294) & 0xFFFFFFFF;
$l2 = ((($l2 << (3 & 31)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l1 = $l7;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t57 = ($l2 === 0);
if ($t57) { break 2; }
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t58 = $l1 + 4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l5 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l9 = unpack('V', $__astroCompiler_M, $t59)[1];
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t60 = C7071::f7071($l9, $l5);
$t61 = $t60;
if ($t61) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 4;
C2662::f2662(((($l6 + 32) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l7, $l8);
} while (false);
$t62 = $l6 + 32; $t63 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
break 3;
} while (false);
C301::f301(($l6 + 60) & 0xFFFFFFFF);
break 3;
} while (false);
$t64 = $l6 + 48; $t65 = $l9; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l6 + 44; $t67 = $l8; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l6 + 40; $t69 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l6 + 36; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l6 + 32; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
C301::f301(($l6 + 60) & 0xFFFFFFFF);
$t74 = $l6 + 48; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 16; $t76 = unpack('V', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l6 + 40; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 8; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l6 + 32; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
break 2;
} while (false);
$t83 = $l0 + 16; $t84 = $l4; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 12; $t86 = $l3; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0 + 8; $t88 = 5; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 4; $t90 = 1099164; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0; $t92 = 0; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
