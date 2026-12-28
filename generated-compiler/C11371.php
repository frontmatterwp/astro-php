<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11371 {
public static function f11371($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = ($l1 >= 8388608);
if ($t0) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t1 = C11384::f11384($l0);
$t2 = ($t1 + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 5; } elseif ($t2 === 4) { break 6; } elseif ($t2 === 5) { break 7; } else { break 1; }
} while (false);
C11753::f11753(1221320, 14, 1221392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11385::f11385(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 1; }
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t5 = $l2 + 56; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
$t7 = $l2 + 60; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t8 = $l2 + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = unpack('V', $__astroCompiler_M, $t7)[1];
$t10 = C11380::f11380($l0, unpack('V', $__astroCompiler_M, $t8)[1]);
$l0 = ((__mul32($t9, $t10)) + $l0) & 0xFFFFFFFF;
break 9;
} while (false);
$l0 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
break 8;
} while (false);
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t11 = $l2 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 0);
if ($t12) { break 1; }
$t13 = $l2 + 52; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 60; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = unpack('V', $__astroCompiler_M, $t14)[1];
$t16 = C11351::f11351(1);
$l1 = __mul32($t16, $l1);
$t17 = C11380::f11380($l1, $l0);
$l0 = ((__mul32($t15, $t17)) + $l1) & 0xFFFFFFFF;
break 8;
} while (false);
$t18 = C11351::f11351(1);
$l0 = __mul32($t18, $l1);
break 7;
} while (false);
C11385::f11385(($l2 + 16) & 0xFFFFFFFF, $l0);
do {
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ord($__astroCompiler_M[$t19]);
if ($t20) { break 1; }
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t21 = $l2 + 56; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 1; }
$t23 = $l2 + 60; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l0 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t24 = $l2 + 52; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = unpack('V', $__astroCompiler_M, $t23)[1];
$t26 = C11380::f11380($l0, unpack('V', $__astroCompiler_M, $t24)[1]);
$l0 = ((__mul32($t25, $t26)) + $l0) & 0xFFFFFFFF;
break 8;
} while (false);
$l0 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
break 7;
} while (false);
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t27 = $l2 + 56; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) === 0);
if ($t28) { break 1; }
$t29 = $l2 + 52; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l0 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l2 + 60; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = unpack('V', $__astroCompiler_M, $t30)[1];
$t32 = C11351::f11351(2);
$l1 = __mul32($t32, $l1);
$t33 = C11380::f11380($l1, $l0);
$l0 = ((__mul32($t31, $t33)) + $l1) & 0xFFFFFFFF;
break 7;
} while (false);
$t34 = C11351::f11351(2);
$l0 = __mul32($t34, $l1);
break 6;
} while (false);
C11385::f11385(($l2 + 24) & 0xFFFFFFFF, $l0);
do {
$t35 = $l2 + 24; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = ord($__astroCompiler_M[$t35]);
if ($t36) { break 1; }
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t37 = $l2 + 56; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) === 0);
if ($t38) { break 1; }
$t39 = $l2 + 60; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l0 = __divu(((($l1 << (3 & 31)) & 0xFFFFFFFF) | 2), 3);
$t40 = $l2 + 52; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = unpack('V', $__astroCompiler_M, $t39)[1];
$t42 = C11380::f11380($l0, unpack('V', $__astroCompiler_M, $t40)[1]);
$l0 = ((__mul32($t41, $t42)) + $l0) & 0xFFFFFFFF;
break 7;
} while (false);
$l0 = __divu(((($l1 << (3 & 31)) & 0xFFFFFFFF) | 2), 3);
break 6;
} while (false);
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t43 = $l2 + 56; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = ((unpack('V', $__astroCompiler_M, $t43)[1]) === 0);
if ($t44) { break 1; }
$t45 = $l2 + 60; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l3 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l2 + 52; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l4 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = C11368::f11368($l1);
$l0 = $t47;
$t48 = C11380::f11380($l0, $l4);
$l0 = ($l0 + (__mul32($l3, $t48))) & 0xFFFFFFFF;
break 6;
} while (false);
$t49 = C11368::f11368($l1);
$l0 = $t49;
break 5;
} while (false);
C11385::f11385(($l2 + 32) & 0xFFFFFFFF, $l0);
do {
$t50 = $l2 + 32; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$t51 = ord($__astroCompiler_M[$t50]);
if ($t51) { break 1; }
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t52 = $l2 + 56; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = ((unpack('V', $__astroCompiler_M, $t52)[1]) === 0);
if ($t53) { break 1; }
$t54 = $l2 + 60; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l0 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$t55 = $l2 + 52; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = unpack('V', $__astroCompiler_M, $t54)[1];
$t57 = C11380::f11380($l0, unpack('V', $__astroCompiler_M, $t55)[1]);
$l0 = ((__mul32($t56, $t57)) + $l0) & 0xFFFFFFFF;
break 6;
} while (false);
$l0 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
break 5;
} while (false);
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t58 = $l2 + 56; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = ((unpack('V', $__astroCompiler_M, $t58)[1]) === 0);
if ($t59) { break 1; }
$t60 = $l2 + 52; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l0 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l2 + 60; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = unpack('V', $__astroCompiler_M, $t61)[1];
$t63 = C11351::f11351(4);
$l1 = __mul32($t63, $l1);
$t64 = C11380::f11380($l1, $l0);
$l0 = ((__mul32($t62, $t64)) + $l1) & 0xFFFFFFFF;
break 5;
} while (false);
$t65 = C11351::f11351(4);
$l0 = __mul32($t65, $l1);
break 4;
} while (false);
C11385::f11385(($l2 + 40) & 0xFFFFFFFF, $l0);
do {
$t66 = $l2 + 40; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = ord($__astroCompiler_M[$t66]);
if ($t67) { break 1; }
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t68 = $l2 + 56; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = ((unpack('V', $__astroCompiler_M, $t68)[1]) === 0);
if ($t69) { break 1; }
$t70 = $l2 + 60; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l0 = __divu(((($l1 << (3 & 31)) & 0xFFFFFFFF) | 4), 5);
$t71 = $l2 + 52; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = unpack('V', $__astroCompiler_M, $t70)[1];
$t73 = C11380::f11380($l0, unpack('V', $__astroCompiler_M, $t71)[1]);
$l0 = ((__mul32($t72, $t73)) + $l0) & 0xFFFFFFFF;
break 5;
} while (false);
$l0 = __divu(((($l1 << (3 & 31)) & 0xFFFFFFFF) | 4), 5);
break 4;
} while (false);
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t74 = $l2 + 56; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((unpack('V', $__astroCompiler_M, $t74)[1]) === 0);
if ($t75) { break 1; }
$t76 = $l2 + 60; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l3 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l2 + 52; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l4 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = C11369::f11369($l1);
$l0 = $t78;
$t79 = C11380::f11380($l0, $l4);
$l0 = ($l0 + (__mul32($l3, $t79))) & 0xFFFFFFFF;
break 4;
} while (false);
$t80 = C11369::f11369($l1);
$l0 = $t80;
break 3;
} while (false);
C11385::f11385(($l2 + 48) & 0xFFFFFFFF, $l0);
do {
$t81 = $l2 + 48; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$t82 = ord($__astroCompiler_M[$t81]);
if ($t82) { break 1; }
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t83 = $l2 + 56; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = ((unpack('V', $__astroCompiler_M, $t83)[1]) === 0);
if ($t84) { break 1; }
$t85 = $l2 + 60; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l0 = __divu(((($l1 << (3 & 31)) & 0xFFFFFFFF) | 4), 6);
$t86 = $l2 + 52; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = unpack('V', $__astroCompiler_M, $t85)[1];
$t88 = C11380::f11380($l0, unpack('V', $__astroCompiler_M, $t86)[1]);
$l0 = ((__mul32($t87, $t88)) + $l0) & 0xFFFFFFFF;
break 4;
} while (false);
$l0 = __divu(((($l1 << (3 & 31)) & 0xFFFFFFFF) | 4), 6);
break 3;
} while (false);
C11387::f11387(($l2 + 52) & 0xFFFFFFFF, $l0);
do {
$t89 = $l2 + 56; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = ((unpack('V', $__astroCompiler_M, $t89)[1]) === 0);
if ($t90) { break 1; }
$t91 = $l2 + 60; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l3 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l2 + 52; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l4 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = C11370::f11370($l1);
$l0 = $t93;
$t94 = C11380::f11380($l0, $l4);
$l0 = ($l0 + (__mul32($l3, $t94))) & 0xFFFFFFFF;
break 3;
} while (false);
$t95 = C11370::f11370($l1);
$l0 = $t95;
break 2;
} while (false);
C11753::f11753(1221334, 41, 1221376);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
