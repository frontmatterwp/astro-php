<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5846 {
public static function f5846($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = C5794::f5794($l1);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 72; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 76; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C7106::f7106(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$t6 = $l2 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ($l3 === (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
do {
$t10 = ($l3 > 15);
if ($t10) { break 1; }
$t11 = $l2 + 44; $t12 = 2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l2 + 36; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 40; $t16 = ($l4 + $l3) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5847::f5847(($l2 + 16) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF);
$t17 = $l2 + 16; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) === 0);
if ($t18) { break 4; }
$t19 = $l2 + 17; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = (((ord($__astroCompiler_M[$t19])) & 255) !== 92);
if ($t20) { continue 1; }
C5847::f5847(($l2 + 8) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF);
$t21 = $l2 + 8; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 0);
if ($t22) { continue 1; }
do {
do {
do {
$t23 = $l2 + 9; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l5 = ord($__astroCompiler_M[$t23]);
$t24 = (($l5 & 255) !== 48);
if ($t24) { break 1; }
do {
do {
$t25 = $l2 + 44; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ord($__astroCompiler_M[$t25]);
if ($t26 === 0) { continue 6; } elseif ($t26 === 1) { break 2; } elseif ($t26 === 2) { break 1; } else { break 2; }
} while (false);
$t27 = $l2 + 36; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l5 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 40; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ($l5 === (unpack('V', $__astroCompiler_M, $t28)[1]));
if ($t29) { break 3; }
$t30 = $l5; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = $l2 + 45; $t32 = ord($__astroCompiler_M[$t30]); if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l2 + 44; $t34 = 1; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = $l2 + 36; $t36 = ($l5 + 1) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = $l2 + 45; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = (((((ord($__astroCompiler_M[$t37])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t38) { continue 4; }
$t39 = $l0; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = C5810::f5810(unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1]);
$l5 = $t41;
break 6;
} while (false);
$t42 = (((($l5 + 4294967247) & 0xFFFFFFFF) & 255) < 7);
if ($t42) { break 2; }
$t43 = (($l5 & 254) !== 56);
if ($t43) { continue 3; }
$t44 = $l0; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = C5824::f5824(unpack('V', $__astroCompiler_M, $t44)[1], unpack('V', $__astroCompiler_M, $t45)[1]);
$l5 = $t46;
break 5;
} while (false);
$t47 = $l2 + 44; $t48 = 0; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255);
continue 2;
} while (false);
break;
}
$t49 = $l0; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = C5810::f5810(unpack('V', $__astroCompiler_M, $t49)[1], unpack('V', $__astroCompiler_M, $t50)[1]);
$l5 = $t51;
break 2;
} while (false);
$l5 = ($l4 + $l3) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967287) & 0xFFFFFFFF;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l8 = 0;
$l5 = $l4;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t52 = ($l5 >= $l7);
if ($t52) { break 4; }
do {
do {
do {
do {
do {
$t53 = C5957::f5957($l7, $l5);
$l9 = $t53;
$t54 = ($l9 <= 3);
if ($t54) { break 1; }
$t55 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l10 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = (((((16843008 - ($l10 ^ 1549556828)) & 0xFFFFFFFF) | $l10) & 2155905152) !== 2155905152);
if ($t56) { break 2; }
$l10 = (($l5 & 4294967292) + 4) & 0xFFFFFFFF;
$t57 = ($l9 >= 9);
if ($t57) { break 4; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t58 = ($l10 >= $l7);
if ($t58) { break 10; }
$t59 = $l10; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = ((ord($__astroCompiler_M[$t59])) === 92);
if ($t60) { break 6; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t61 = ($l5 >= $l7);
if ($t61) { break 9; }
$t62 = $l5; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = ((ord($__astroCompiler_M[$t62])) === 92);
if ($t63) { break 3; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t64 = ($l5 >= $l7);
if ($t64) { break 8; }
$t65 = $l5; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$t66 = ((ord($__astroCompiler_M[$t65])) === 92);
if ($t66) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l5;
break 2;
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t67 = ($l10 > $l6);
if ($t67) { break 2; }
$t68 = $l10; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l5 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = (((((16843008 - ($l5 ^ 1549556828)) & 0xFFFFFFFF) | $l5) & 2155905152) !== 2155905152);
if ($t69) { break 2; }
$t70 = (($l10 + 4) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l5 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = (((((16843008 - ($l5 ^ 1549556828)) & 0xFFFFFFFF) | $l5) & 2155905152) !== 2155905152);
if ($t71) { break 2; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t72 = ($l10 >= $l7);
if ($t72) { break 6; }
$t73 = $l10; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$t74 = ((ord($__astroCompiler_M[$t73])) === 92);
if ($t74) { break 2; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l10 + 1) & 0xFFFFFFFF;
$l9 = $l8 & 1;
$t75 = C5957::f5957($l10, $l4);
$l10 = $t75;
$l8 = 0;
$t76 = $l9;
if ($t76) { continue 1; }
$l8 = 1;
do {
$t77 = (((($l10 + $l4) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$l9 = ord($__astroCompiler_M[$t77]);
$t78 = ($l9 === 48);
if ($t78) { break 1; }
$t79 = ($l9 === 92);
if ($t79) { continue 2; }
$t80 = (((($l9 + 4294967247) & 0xFFFFFFFF) & 255) < 7);
if ($t80) { break 3; }
$l8 = 0;
$t81 = (($l9 & 254) !== 56);
if ($t81) { continue 2; }
$t82 = $l0; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 4; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = C5824::f5824(unpack('V', $__astroCompiler_M, $t82)[1], unpack('V', $__astroCompiler_M, $t83)[1]);
C5648::f5648($l1, $t84);
break 5;
} while (false);
$l8 = 0;
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$t85 = ($l10 >= $l3);
if ($t85) { continue 1; }
$l8 = 0;
$t86 = ($l4 === 0);
if ($t86) { continue 1; }
$l8 = 0;
$t87 = (($l4 + $l10) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$t88 = (((((ord($__astroCompiler_M[$t87])) + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t88) { continue 1; }
break;
}
$t89 = $l0; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 4; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = C5810::f5810(unpack('V', $__astroCompiler_M, $t89)[1], unpack('V', $__astroCompiler_M, $t90)[1]);
C5648::f5648($l1, $t91);
break 3;
} while (false);
$t92 = $l0; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 4; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = C5810::f5810(unpack('V', $__astroCompiler_M, $t92)[1], unpack('V', $__astroCompiler_M, $t93)[1]);
C5648::f5648($l1, $t94);
break 2;
} while (false);
C5648::f5648($l1, $l5);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
