<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C80 {
public static function f80($l0, $l1, $l2) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l2 + 44) & 0xFFFFFFFF;
$l5 = ($l2 + 184) & 0xFFFFFFFF;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$l8 = ($l6 + (__mul32($l7, 160))) & 0xFFFFFFFF;
$l9 = ($l3 + 36) & 0xFFFFFFFF;
$l10 = ((($l3 + 8) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l11 = ((($l3 + 84) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l12 = ((($l3 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l13 = 0;
$l14 = 0;
$l15 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l1 = $l6;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t2 = ($l1 !== $l8);
if ($t2) { break 1; }
$l6 = 4294967294;
break 2;
} while (false);
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$l6 = ((__s32($l6) < __s32(0))) ? ($l6 ^ 2147483648) : 19;
$t4 = ($l6 === 1);
if ($t4) { break 1; }
$t5 = ($l6 !== 24);
if ($t5) { break 2; }
break 4;
} while (false);
$t6 = $l2 + 230; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) === 0);
if ($t7) { break 1; }
$t8 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 4294967295);
if ($t9) { break 1; }
C8917::f8917($l3, $l2);
$t10 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C10428::f10428(($l3 + 84) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
__copy($__astroCompiler_M, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 84) & 0xFFFFFFFF, 76);
do {
do {
$t12 = $l2 + 184; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) === 4294967295);
if ($t13) { break 1; }
$t14 = $l3 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l6 === 4294967294);
if ($t15) { break 2; }
$t16 = $l3 + 84; $t17 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
__copy($__astroCompiler_M, $l11, $l12, 72);
C620::f620($l5, ($l3 + 84) & 0xFFFFFFFF);
break 5;
} while (false);
do {
do {
$t18 = $l3 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + 2) & 0xFFFFFFFF;
if ($t19 === 0) { break 4; } elseif ($t19 === 1) { break 2; } else { break 1; }
} while (false);
C308::f308(($l3 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
C20::f20($l12);
C20::f20($l10);
C20::f20($l9);
break 2;
} while (false);
C11809::f11809(1082080);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t20 = $l15 & 1;
if ($t20) { break 1; }
do {
$t21 = $l2 + 228; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ord($__astroCompiler_M[$t21]);
if ($t22) { break 1; }
do {
$t23 = (($l14 & 1) === 0);
if ($t23) { break 1; }
$t24 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
$l6 = ((__s32($l6) < __s32(0))) ? ($l6 ^ 2147483648) : 19;
$t25 = ($l6 > 16);
if ($t25) { break 1; }
$t26 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 66562;
if ($t26) { break 2; }
} while (false);
C7486::f7486(($l3 + 84) & 0xFFFFFFFF, $l2, 10);
$t27 = $l3 + 84; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l6 === 4294967294);
if ($t28) { break 1; }
$t29 = $l3 + 112; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 28; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 104; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 20; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 96; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 12; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 88; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 4; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
break 3;
} while (false);
C8876::f8876(($l3 + 84) & 0xFFFFFFFF, $l2);
$t41 = $l3 + 84; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l6 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = ($l6 === 4294967294);
if ($t42) { break 1; }
$t43 = $l3 + 112; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 28; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 104; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 20; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l3 + 96; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 12; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l3 + 88; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 4; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
break 2;
} while (false);
C75::f75(($l3 + 84) & 0xFFFFFFFF, $l1, $l2);
do {
$t55 = $l3 + 84; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l6 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ($l6 === 4294967294);
if ($t56) { break 1; }
$t57 = $l3 + 112; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 28; $t59 = unpack('V', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l3 + 104; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 20; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l3 + 96; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 12; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l3 + 88; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 4; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
break 2;
} while (false);
do {
$t69 = $l2 + 228; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$t70 = ((ord($__astroCompiler_M[$t69])) === 0);
if ($t70) { break 1; }
$t71 = C9150::f9150($l4, 141, 1);
$t72 = $t71;
if ($t72) { break 1; }
$t73 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = ((unpack('V', $__astroCompiler_M, $t73)[1]) !== 2147483661);
if ($t74) { break 1; }
$t75 = ($l7 === $l13);
if ($t75) { break 1; }
C7486::f7486(($l3 + 84) & 0xFFFFFFFF, $l2, 59);
$t76 = $l3 + 84; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l6 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = ($l6 === 4294967294);
if ($t77) { break 1; }
$t78 = $l3 + 112; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 28; $t80 = unpack('V', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 104; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 20; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l3 + 96; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 12; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l3 + 88; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 4; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
break 2;
} while (false);
$l6 = ($l1 + 160) & 0xFFFFFFFF;
$l15 = 0;
$t90 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l1 = unpack('V', $__astroCompiler_M, $t90)[1];
$l1 = ((__s32($l1) < __s32(0))) ? ($l1 ^ 2147483648) : 19;
$l14 = ((int)(($l1 < 17))) & (66562 >> (($l1 & 131071) & 31));
continue 4;
} while (false);
$t91 = $l0; $t92 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
return;
} while (false);
$l1 = ($l1 + 160) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
