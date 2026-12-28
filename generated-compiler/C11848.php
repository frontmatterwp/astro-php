<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11848 {
public static function f11848($l0, $l1, $l2) {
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
$l15 = 0.0;
$l3 = ($__astroCompiler_G0 - 816) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
$t1 = $l0; $t2 = 1; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
break 2;
} while (false);
do {
do {
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l4 = ord($__astroCompiler_M[$t3]);
$t4 = ($l4 + 4294967253) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 1; } else { break 2; }
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t5 = ($l2 === 0);
if ($t5) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
C11830::f11830(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
do {
do {
do {
do {
$t6 = $l3 + 49; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l5 = ord($__astroCompiler_M[$t6]);
$t7 = ($l5 === 2);
if ($t7) { break 1; }
$t8 = $l3 + 40; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l12 = unpack('P', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 32; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l13 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = __ltu64((__add64($l13, -38)), -60);
if ($t10) { break 4; }
$t11 = __ltu64(9007199254740992, $l12);
if ($t11) { break 4; }
$t12 = $l5 & 1;
if ($t12) { break 4; }
do {
$t13 = ($l13 > 22);
if ($t13) { break 1; }
$l2 = ($l13 & 0xFFFFFFFF);
$l15 = __u64tof($l12);
$t14 = ($l13 < 0);
if ($t14) { break 3; }
$t15 = (($l2 << (3 & 31)) & 0xFFFFFFFF) + 1279808; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l15 = (unpack('e', $__astroCompiler_M, $t15)[1]) * $l15;
break 4;
} while (false);
$t16 = (((((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1257328) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
C11867::f11867($l3, $l12, 0, unpack('P', $__astroCompiler_M, $t16)[1], 0);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('P', $__astroCompiler_M, $t17)[1]) !== 0);
if ($t18) { break 4; }
$t19 = $l3; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l14 = unpack('P', $__astroCompiler_M, $t19)[1];
$t20 = __ltu64(9007199254740992, $l14);
if ($t20) { break 4; }
$l15 = (__u64tof($l14)) * (1.0E+22);
break 3;
} while (false);
do {
do {
do {
do {
$t21 = ($l2 + 4294967293) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 4; } elseif ($t21 === 2) { break 4; } elseif ($t21 === 3) { break 4; } elseif ($t21 === 4) { break 4; } elseif ($t21 === 5) { break 1; } else { break 4; }
} while (false);
$t22 = $l1; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = (((unpack('P', $__astroCompiler_M, $t22)[1]) & -2314885530818453537) !== 6436850368004902473);
if ($t23) { break 3; }
$l15 = INF;
break 2;
} while (false);
do {
$t24 = $l1; if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$t25 = $l1 + 2; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l12 = (((ord($__astroCompiler_M[$t24]) | (ord($__astroCompiler_M[$t24 + 1]) << 8))) | ((ord($__astroCompiler_M[$t25])) << (16 & 63))) & 14671839;
$t26 = ($l12 !== 4607561);
if ($t26) { break 1; }
$l15 = INF;
break 2;
} while (false);
$t27 = ($l12 !== 5128526);
if ($t27) { break 2; }
$l15 = NAN;
} while (false);
$t28 = $l0 + 8; $t29 = (($l4 === 45)) ? (-$l15) : $l15; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__stb($__astroCompiler_M, $t28, pack('e', $t29));
$t30 = $l0; $t31 = 0; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
break 7;
} while (false);
$t32 = $l0 + 1; $t33 = 1; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l0; $t35 = 1; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
break 6;
} while (false);
$t36 = ((1279808 - (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$l15 = __fdiv($l15, (unpack('e', $__astroCompiler_M, $t36)[1]));
} while (false);
$t37 = $l0; $t38 = 0; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$t39 = $l0 + 8; $t40 = (($l4 === 45)) ? (-$l15) : $l15; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__stb($__astroCompiler_M, $t39, pack('e', $t40));
break 4;
} while (false);
C11765::f11765(($l3 + 16) & 0xFFFFFFFF, $l13, $l12);
$t41 = $l3 + 24; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l6 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = (($l5 & 1) === 0);
if ($t42) { break 2; }
$t43 = (__s32($l6) <= __s32(4294967295));
if ($t43) { break 2; }
C11765::f11765(($l3 + 32) & 0xFFFFFFFF, $l13, __add64($l12, 1));
$t44 = $l3 + 40; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l3 + 16; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 32; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$l6 = (((unpack('P', $__astroCompiler_M, $t45)[1]) === (unpack('P', $__astroCompiler_M, $t46)[1]))) ? ((($l6 === (unpack('V', $__astroCompiler_M, $t44)[1]))) ? $l6 : 4294967295) : 4294967295;
break 2;
} while (false);
$t47 = $l0; $t48 = 257; if ($t47 < 0 || $t47 + 2 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255);
break 2;
} while (false);
do {
do {
$t49 = (__s32($l6) < __s32(0));
if ($t49) { break 1; }
$t50 = $l3 + 16; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$l12 = unpack('P', $__astroCompiler_M, $t50)[1];
break 2;
} while (false);
C11829::f11829(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
$l12 = 0;
do {
do {
$t51 = $l3 + 32; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = ((unpack('V', $__astroCompiler_M, $t51)[1]) === 0);
if ($t52) { break 1; }
$t53 = $l3 + 36; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l2 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = (__s32($l2) < __s32(4294966972));
if ($t54) { break 1; }
$l6 = 2047;
$t55 = (__s32($l2) > __s32(309));
if ($t55) { break 3; }
do {
$t56 = (__s32($l2) >= __s32(1));
if ($t56) { break 1; }
$l1 = 0;
break 3;
} while (false);
$l1 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = 60;
do {
$t57 = ($l2 >= 19);
if ($t57) { break 1; }
$t58 = $l2 + 1257848; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$l5 = ord($__astroCompiler_M[$t58]);
} while (false);
C11787::f11787(($l3 + 32) & 0xFFFFFFFF, $l5);
$t59 = $l3 + 36; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l2 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = (__s32($l2) <= __s32(4294965248));
if ($t60) { break 2; }
$l1 = ($l5 + $l1) & 0xFFFFFFFF;
$t61 = (__s32($l2) < __s32(1));
if ($t61) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
break 2;
} while (false);
$l7 = ($l3 + 40) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t62 = $l2;
if ($t62) { break 1; }
$t63 = $l3 + 40; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$l2 = ord($__astroCompiler_M[$t63]);
$t64 = ($l2 > 4);
if ($t64) { break 4; }
$l5 = (($l2 < 2)) ? 2 : 1;
break 2;
} while (false);
$l5 = 60;
$l2 = (0 - $l2) & 0xFFFFFFFF;
$t65 = ($l2 >= 19);
if ($t65) { break 1; }
$t66 = $l2 + 1257848; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$l5 = ord($__astroCompiler_M[$t66]);
} while (false);
C11786::f11786(($l3 + 32) & 0xFFFFFFFF, $l5);
do {
$t67 = $l3 + 36; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l2 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = (__s32($l2) <= __s32(2047));
if ($t68) { break 1; }
$l6 = 2047;
break 4;
} while (false);
$l1 = ($l1 - $l5) & 0xFFFFFFFF;
$t69 = (__s32($l2) < __s32(1));
if ($t69) { continue 1; }
break;
}
} while (false);
do {
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t70 = (__s32($l2) > __s32(4294966273));
if ($t70) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = (4294966274 - $l2) & 0xFFFFFFFF;
$l1 = (($l1 < 60)) ? $l1 : 60;
C11787::f11787(($l3 + 32) & 0xFFFFFFFF, $l1);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
$t71 = ($l2 < 4294966274);
if ($t71) { continue 1; }
break;
}
} while (false);
$t72 = (__s32((($l2 + 1023) & 0xFFFFFFFF)) > __s32(2046));
if ($t72) { break 1; }
C11786::f11786(($l3 + 32) & 0xFFFFFFFF, 53);
do {
do {
do {
do {
do {
do {
$t73 = $l3 + 32; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l5 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = ($l5 === 0);
if ($t74) { break 1; }
$t75 = $l3 + 36; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l8 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = (__s32($l8) < __s32(0));
if ($t76) { break 1; }
$t77 = ($l8 > 18);
if ($t77) { break 5; }
do {
$t78 = $l8;
if ($t78) { break 1; }
$l13 = 0;
break 5;
} while (false);
do {
$t79 = ($l8 !== 1);
if ($t79) { break 1; }
$l1 = 0;
$l13 = 0;
break 4;
} while (false);
$l9 = $l8 & 1;
$l10 = $l8 & 30;
$l11 = 0;
$l13 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l13 = __mul64($l13, 10);
do {
$l1 = $l11;
$t80 = ($l1 >= $l5);
if ($t80) { break 1; }
$t81 = (((((($l3 + 32) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$l13 = __add64($l13, (ord($__astroCompiler_M[$t81])));
} while (false);
$l13 = __mul64($l13, 10);
do {
$l11 = ($l1 + 1) & 0xFFFFFFFF;
$t82 = ($l11 >= $l5);
if ($t82) { break 1; }
$t83 = (((((($l3 + 32) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$l13 = __add64($l13, (ord($__astroCompiler_M[$t83])));
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t84 = ($l11 === $l10);
if ($t84) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l2 + 1022) & 0xFFFFFFFF;
break 6;
} while (false);
$t85 = ($l9 === 0);
if ($t85) { break 2; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
$l13 = __mul64($l13, 10);
$t86 = ($l1 >= $l5);
if ($t86) { break 1; }
$t87 = (($l7 + $l1) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$l13 = __add64($l13, (ord($__astroCompiler_M[$t87])));
} while (false);
do {
$t88 = ($l8 >= $l5);
if ($t88) { break 1; }
$l11 = ($l7 + $l8) & 0xFFFFFFFF;
$t89 = $l11; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$l1 = ord($__astroCompiler_M[$t89]);
do {
do {
do {
$t90 = ((($l8 + 1) & 0xFFFFFFFF) !== $l5);
if ($t90) { break 1; }
$t91 = (($l1 & 255) === 5);
if ($t91) { break 2; }
} while (false);
$t92 = (($l1 & 255) > 4);
if ($t92) { break 2; }
break 3;
} while (false);
$t93 = $l3 + 808; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$t94 = ord($__astroCompiler_M[$t93]);
if ($t94) { break 1; }
$t95 = ($l8 === 0);
if ($t95) { break 2; }
$t96 = (($l11 + 4294967295) & 0xFFFFFFFF); if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$t97 = (((ord($__astroCompiler_M[$t96])) & 1) === 0);
if ($t97) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
} while (false);
$t98 = __ltu64($l13, 9007199254740992);
if ($t98) { break 2; }
} while (false);
C11787::f11787(($l3 + 32) & 0xFFFFFFFF, 1);
$t99 = C11788::f11788(($l3 + 32) & 0xFFFFFFFF);
$l13 = $t99;
$t100 = (__s32((($l2 + 1024) & 0xFFFFFFFF)) > __s32(2046));
if ($t100) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
} while (false);
$l12 = $l13 & 4503599627370495;
$l6 = (((__ltu64($l13, 4503599627370496)) ? 1022 : 1023) + $l2) & 0xFFFFFFFF;
} while (false);
$t101 = $l0; $t102 = 0; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255);
$l15 = unpack('e', pack('q', (($l6 << (52 & 63)) | $l12)))[1];
$t103 = $l0 + 8; $t104 = (($l4 === 45)) ? (-$l15) : $l15; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__stb($__astroCompiler_M, $t103, pack('e', $t104));
} while (false);
$__astroCompiler_G0 = ($l3 + 816) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
