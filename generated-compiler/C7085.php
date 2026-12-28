<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7085 {
public static function f7085($l0, $l1) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = ($l0 != (0.0));
if ($t0) { break 1; }
$t1 = $l1; $t2 = 48; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$l3 = ($l1 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$l11 = unpack('q', pack('e', $l0))[1];
$t3 = ($l11 >= 0);
if ($t3) { break 1; }
$t4 = $l1; $t5 = 45; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
$l12 = ($l11 << (1 & 63)) & 9007199254740990;
do {
do {
do {
$l4 = (((__shru64($l11, 52)) & 0xFFFFFFFF)) & 2047;
$t6 = $l4;
if ($t6) { break 1; }
$l3 = 4294966222;
break 2;
} while (false);
$l3 = ($l4 + 4294966221) & 0xFFFFFFFF;
do {
$t7 = ($l12 === 0);
if ($t7) { break 1; }
$l12 = $l12 | 9007199254740992;
break 2;
} while (false);
$l5 = (__s32((((__mul32($l3, 631305)) + 4294705633) & 0xFFFFFFFF)) >> (21 & 31)) & 0xFFFFFFFF;
$t8 = ((1178664 - (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l12 = unpack('P', $__astroCompiler_M, $t8)[1];
$l3 = (((__s32((__mul32($l5, 4293225649))) >> (19 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l13 = ((11 - $l3) & 0xFFFFFFFF);
C11867::f11867(($l2 + 64) & 0xFFFFFFFF, __shru64((__add64((__shru64($l12, 53)), $l12)), $l13), 0, 1844674407370955162, 0);
do {
$t9 = $l2 + 72; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l11 = unpack('P', $__astroCompiler_M, $t9)[1];
$l13 = __add64((__shru64((__sub64($l12, (__shru64($l12, 54)))), $l13)), (((int)(((($l4 + 4294966213) & 0xFFFFFFFF) < 4294967290)))));
$t10 = __ltu64((__mul64($l11, 10)), $l13);
if ($t10) { break 1; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l11 = __shru64($l12, (((10 - $l3) & 0xFFFFFFFF)));
$l11 = __sub64($l11, (__shru64($l11, 1)));
$l12 = ((int)(__ltu64($l11, $l13)));
$l11 = __add64(((($l4 === 998)) ? (((($l11 & 0xFFFFFFFF)) & 1) ? -1 : $l12) : $l12), $l11);
break 2;
} while (false);
$l5 = (__s32((__mul32($l3, 315653))) >> (20 & 31)) & 0xFFFFFFFF;
$l4 = (2 - $l5) & 0xFFFFFFFF;
$l6 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$t11 = (($l6 + 1178664) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l13 = unpack('P', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 88; $t13 = $l13; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = (($l6 + 1178656) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l14 = unpack('P', $__astroCompiler_M, $t14)[1];
$t15 = $l2 + 80; $t16 = $l14; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$l4 = (((__s32((__mul32($l4, 1741647))) >> (19 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l15 = ($l12 | 1) << ($l4 & 63);
C11867::f11867(($l2 + 48) & 0xFFFFFFFF, $l13, 0, $l15, 0);
C11867::f11867(($l2 + 32) & 0xFFFFFFFF, $l14, 0, $l15, 0);
$t17 = $l2 + 56; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 40; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l14 = unpack('P', $__astroCompiler_M, $t18)[1];
$t19 = $l2 + 48; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l16 = __add64($l14, (unpack('P', $__astroCompiler_M, $t19)[1]));
$l14 = __add64((unpack('P', $__astroCompiler_M, $t17)[1]), (((int)(__ltu64($l16, $l14)))));
C11867::f11867(($l2 + 16) & 0xFFFFFFFF, $l14, 0, 4722366482869645214, 0);
$l15 = $l11 & 1;
do {
do {
do {
do {
$l6 = ((__shru64($l13, ((($l4 & 63) ^ 63)))) & 0xFFFFFFFF);
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l11 = __shru64((unpack('P', $__astroCompiler_M, $t20)[1]), 8);
$l3 = ((__add64((__mul64($l11, 4294966296)), $l14)) & 0xFFFFFFFF);
$t21 = ($l6 > $l3);
if ($t21) { break 1; }
$t22 = ($l6 < $l3);
if ($t22) { break 4; }
C7083::f7083(($l2 + 8) & 0xFFFFFFFF, __add64($l12, -1), ($l2 + 80) & 0xFFFFFFFF, $l4);
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ord($__astroCompiler_M[$t23]);
if ($t24) { break 2; }
$t25 = $l2 + 9; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((int)(($l15 === 0))) & (ord($__astroCompiler_M[$t25]));
if ($t26) { break 2; }
break 4;
} while (false);
$t27 = (((((($l15 & 0xFFFFFFFF)) ^ 1) | ((int)(($l16 !== 0)))) | $l3) === 0);
if ($t27) { break 2; }
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l11 = __add64($l11, -1);
$l3 = 1000;
} while (false);
$l6 = ($l3 - ($l6 >> (1 & 31))) & 0xFFFFFFFF;
$l3 = ((__mul32($l6, 656)) + 32800) & 0xFFFFFFFF;
$l7 = $l3 >> (16 & 31);
$l11 = __add64((__mul64($l11, 10)), $l7);
$t28 = (($l3 & 65520) >= 656);
if ($t28) { break 1; }
C7083::f7083($l2, $l12, ($l2 + 80) & 0xFFFFFFFF, $l4);
do {
$t29 = $l2; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = ((ord($__astroCompiler_M[$t29])) !== ($l6 & 1));
if ($t30) { break 1; }
$t31 = $l2 + 1; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l11 = __sub64($l11, ((((ord($__astroCompiler_M[$t31])) & $l7)) & 1));
break 2;
} while (false);
$l11 = __add64($l11, -1);
} while (false);
$t32 = $l2 + 88; $t33 = 0; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l2 + 80; $t35 = 0; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l2 + 96; $t37 = 0; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$l12 = (__shru64((__mul64($l11, 28999941890838049)), 8)) | (__mul64($l11, 2377900603251621888));
$l3 = (int)(__ltu64($l12, 184467440738));
$l8 = ($l3) ? 4 : 0;
$l11 = ($l3) ? $l12 : $l11;
$l12 = ($l11 << (60 & 63)) | (__shru64((__mul64($l11, 182622766329724561)), 4));
$l3 = (int)(__ltu64($l12, 1844674407370956));
$l9 = ($l3) ? 2 : 0;
$l11 = ($l3) ? $l12 : $l11;
$l12 = ($l11 << (62 & 63)) | (__shru64((__mul64($l11, -8116567392432202711)), 2));
$l7 = (int)(__ltu64($l12, 184467440737095517));
$l11 = ($l7) ? $l12 : $l11;
$l12 = ($l11 << (63 & 63)) | (__shru64((__mul64($l11, -3689348814741910323)), 1));
$l10 = (int)(__ltu64($l12, 1844674407370955162));
$l6 = ((((((($l8 | $l9) | $l7) << (1 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
do {
do {
$l11 = ($l10) ? $l12 : $l11;
$t38 = __ltu64(99999999, $l11);
if ($t38) { break 1; }
$t39 = C7084::f7084(($l11 & 0xFFFFFFFF), ($l2 + 80) & 0xFFFFFFFF);
$l4 = $t39 & 255;
break 2;
} while (false);
$l12 = __divu64($l11, 100000000);
$t40 = C7084::f7084(($l12 & 0xFFFFFFFF), ($l2 + 80) & 0xFFFFFFFF);
$l4 = $t40 & 255;
$l3 = ((($l2 + 80) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$l11 = __add64((__shru64((__mul64((__sub64($l11, (__mul64($l12, 100000000)))), 281474978)), 16)), 1);
$t41 = ((((__shru64($l11, 31)) & 0xFFFFFFFF)) & 510) + 1173570; if ($t41 < 0 || $t41 + 2 > $__astroCompiler_N) __oob($t41);
$t42 = $l3; $t43 = (ord($__astroCompiler_M[$t41]) | (ord($__astroCompiler_M[$t41 + 1]) << 8)); if ($t42 < 0 || $t42 + 2 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255);
$l11 = __mul64(($l11 & 4294967295), 100);
$t44 = ((((__shru64($l11, 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t44 < 0 || $t44 + 2 > $__astroCompiler_N) __oob($t44);
$t45 = $l3 + 2; $t46 = (ord($__astroCompiler_M[$t44]) | (ord($__astroCompiler_M[$t44 + 1]) << 8)); if ($t45 < 0 || $t45 + 2 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255);
$l11 = __mul64(($l11 & 4294967292), 100);
$t47 = ((((__shru64($l11, 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t47 < 0 || $t47 + 2 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 4; $t49 = (ord($__astroCompiler_M[$t47]) | (ord($__astroCompiler_M[$t47 + 1]) << 8)); if ($t48 < 0 || $t48 + 2 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255);
$t50 = ((((__shru64((__mul64(($l11 & 4294967280), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t50 < 0 || $t50 + 2 > $__astroCompiler_N) __oob($t50);
$t51 = $l3 + 6; $t52 = (ord($__astroCompiler_M[$t50]) | (ord($__astroCompiler_M[$t50 + 1]) << 8)); if ($t51 < 0 || $t51 + 2 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
} while (false);
$l3 = ($l6 + $l4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t53 = (__s32($l6) < __s32(0));
if ($t53) { break 1; }
$t54 = (__s32($l3) < __s32(22));
if ($t54) { break 2; }
} while (false);
$l5 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t55 = ($l5 < 21);
if ($t55) { break 2; }
$t56 = ((($l3 + 5) & 0xFFFFFFFF) < 6);
if ($t56) { break 4; }
$t57 = $l2 + 80; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$t58 = $l1; $t59 = ord($__astroCompiler_M[$t57]); if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$t60 = ($l4 !== 1);
if ($t60) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
break 5;
} while (false);
do {
$t61 = ($l4 === 0);
if ($t61) { break 1; }
__copy($__astroCompiler_M, $l1, ($l2 + 80) & 0xFFFFFFFF, $l4);
} while (false);
$l3 = ($l1 + $l4) & 0xFFFFFFFF;
$l1 = ((($l5 + (((((($l8 + $l9) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t62 = ($l1 === 0);
if ($t62) { break 6; }
$t63 = $l3; $t64 = 48; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t65 = ($l3 === 0);
if ($t65) { break 1; }
__copy($__astroCompiler_M, $l1, ($l2 + 80) & 0xFFFFFFFF, $l3);
} while (false);
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
$t66 = $l1; $t67 = 46; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
do {
$l4 = (0 - $l6) & 0xFFFFFFFF;
$t68 = ($l4 === 0);
if ($t68) { break 1; }
__copy($__astroCompiler_M, $l1, ((($l2 + 80) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, $l4);
} while (false);
$l3 = ($l1 - $l6) & 0xFFFFFFFF;
break 4;
} while (false);
$t69 = $l1 + 1; $t70 = 46; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
do {
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t71 = ($l4 === 0);
if ($t71) { break 1; }
__copy($__astroCompiler_M, $l1, (($l2 + 80) & 0xFFFFFFFF) | 1, $l4);
} while (false);
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
break 2;
} while (false);
$t72 = $l1; $t73 = 11824; if ($t72 < 0 || $t72 + 2 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t74 = ($l3 === 0);
if ($t74) { break 2; }
$t75 = $l1; $t76 = 48; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t77 = ($l4 === 0);
if ($t77) { break 1; }
__copy($__astroCompiler_M, $l1, ($l2 + 80) & 0xFFFFFFFF, $l4);
} while (false);
$l3 = ($l1 + $l4) & 0xFFFFFFFF;
break 2;
} while (false);
$t78 = $l1; $t79 = 101; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
$t80 = $l1 + 1; $t81 = ((__s32($l3) > __s32(0))) ? 43 : 45; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255);
$l4 = ($l1 + 2) & 0xFFFFFFFF;
do {
do {
$l3 = (__s32($l5) >> (31 & 31)) & 0xFFFFFFFF;
$l3 = (($l5 ^ $l3) - $l3) & 0xFFFFFFFF;
$t82 = ($l3 > 99);
if ($t82) { break 1; }
do {
$t83 = ($l3 > 9);
if ($t83) { break 1; }
$t84 = $l4; $t85 = $l3 | 48; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
$l3 = 1;
break 3;
} while (false);
$t86 = (($l3 << (1 & 31)) & 0xFFFFFFFF) + 1173570; if ($t86 < 0 || $t86 + 2 > $__astroCompiler_N) __oob($t86);
$t87 = $l4; $t88 = (ord($__astroCompiler_M[$t86]) | (ord($__astroCompiler_M[$t86 + 1]) << 8)); if ($t87 < 0 || $t87 + 2 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255);
$l3 = 2;
break 2;
} while (false);
$l5 = __mul32($l3, 6554);
$t89 = $l1 + 4; $t90 = ((((__mul32(($l5 >> (16 & 31)), 246)) + $l3) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255);
$t91 = (((($l5 >> (15 & 31)) & 510) + 1173570) & 0xFFFFFFFF); if ($t91 < 0 || $t91 + 2 > $__astroCompiler_N) __oob($t91);
$t92 = $l1 + 2; $t93 = (ord($__astroCompiler_M[$t91]) | (ord($__astroCompiler_M[$t91 + 1]) << 8)); if ($t92 < 0 || $t92 + 2 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255);
$l3 = 3;
} while (false);
$l3 = ($l4 + $l3) & 0xFFFFFFFF;
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
