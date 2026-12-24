<?php
namespace AstroPHP\Internal\Generated;
final class C1801 {
public static function f1801($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l2 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = ($l0 != (0.0));
if ($t0) { break 1; }
$t1 = $l1; $t2 = 48; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
$l8 = unpack('q', pack('e', $l0))[1];
$t3 = ($l8 < 0);
if ($t3) { break 1; }
$l1 = $l1;
break 2;
} while (false);
$t4 = $l1; $t5 = 45; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
$l3 = $l1;
$l9 = ($l8 << (1 & 63)) & 9007199254740990;
do {
do {
do {
$l4 = (((__shru64($l8, 52)) & 0xFFFFFFFF)) & 2047;
$t6 = $l4;
if ($t6) { break 1; }
$l10 = $l9;
$l1 = 4294966222;
break 2;
} while (false);
$l1 = ($l4 + 4294966221) & 0xFFFFFFFF;
do {
$t7 = ($l9 === 0);
if ($t7) { break 1; }
$l10 = $l9 | 9007199254740992;
$l1 = $l1;
break 2;
} while (false);
$l5 = (__s32((((__mul32($l1, 631305)) + 4294705633) & 0xFFFFFFFF)) >> (21 & 31)) & 0xFFFFFFFF;
$t8 = ((((292 - $l5) & 0xFFFFFFFF) << (4 & 31)) & 0xFFFFFFFF) + 1140920; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l8 = unpack('P', $__astroPHP_M, $t8)[1];
$l6 = (((__s32((__mul32($l5, 4293225649))) >> (19 & 31)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l9 = ((11 - $l6) & 0xFFFFFFFF);
C1942::f1942(($l2 + 80) & 0xFFFFFFFF, __shru64((__add64((__shru64($l8, 53)), $l8)), $l9), 0, 1844674407370955162, 0);
do {
$t9 = $l2 + 88; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l10 = unpack('P', $__astroPHP_M, $t9)[1];
$l9 = __add64((__shru64((__sub64($l8, (__shru64($l8, 54)))), $l9)), (((int)(((($l4 + 4294966213) & 0xFFFFFFFF) < 4294967290)))));
$t10 = __ltu64((__mul64($l10, 10)), $l9);
if ($t10) { break 1; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$l8 = $l10;
break 3;
} while (false);
$l1 = $l5;
$l8 = __shru64($l8, (((10 - $l6) & 0xFFFFFFFF)));
$l8 = __sub64($l8, (__shru64($l8, 1)));
$l9 = ((int)(__ltu64($l8, $l9)));
$l8 = __add64(((($l4 === 998)) ? (((($l8 & 0xFFFFFFFF)) & 1) ? -1 : $l9) : $l9), $l8);
break 2;
} while (false);
$l4 = $l1;
$l1 = (__s32((__mul32($l4, 315653))) >> (20 & 31)) & 0xFFFFFFFF;
$l5 = (((294 - $l1) & 0xFFFFFFFF) << (4 & 31)) & 0xFFFFFFFF;
$t11 = $l5 + 1140920; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l9 = unpack('P', $__astroPHP_M, $t11)[1];
$l11 = $l10;
$l4 = (((__s32((__mul32(((2 - $l1) & 0xFFFFFFFF), 1741647))) >> (19 & 31)) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$l10 = ($l11 | 1) << ($l4 & 63);
C1942::f1942(($l2 + 64) & 0xFFFFFFFF, $l9, 0, $l10, 0);
$t12 = $l5 + 1140912; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l12 = unpack('P', $__astroPHP_M, $t12)[1];
C1942::f1942(($l2 + 48) & 0xFFFFFFFF, $l12, 0, $l10, 0);
$t13 = $l2 + 72; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 56; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l10 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 64; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l13 = __add64($l10, (unpack('P', $__astroPHP_M, $t15)[1]));
$l10 = __add64((unpack('P', $__astroPHP_M, $t13)[1]), (((int)(__ltu64($l13, $l10)))));
C1942::f1942(($l2 + 32) & 0xFFFFFFFF, $l10, 0, 4722366482869645214, 0);
$l14 = $l8 & 1;
$l5 = $l4 & 63;
$l15 = $l5;
do {
do {
do {
do {
do {
$l6 = ((__shru64($l9, (($l5 ^ 63)))) & 0xFFFFFFFF);
$t16 = $l2 + 40; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l8 = __shru64((unpack('P', $__astroPHP_M, $t16)[1]), 8);
$l5 = ((__add64((__mul64($l8, 4294966296)), $l10)) & 0xFFFFFFFF);
$t17 = ($l6 > $l5);
if ($t17) { break 1; }
$t18 = ($l6 < $l5);
if ($t18) { break 4; }
$l10 = __add64($l11, -1);
C1942::f1942(($l2 + 16) & 0xFFFFFFFF, $l12, 0, $l10, 0);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l13 = ((0 - $l4) & 0xFFFFFFFF);
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l10 = __add64((__mul64($l10, $l9)), (unpack('P', $__astroPHP_M, $t20)[1]));
$t21 = ((((__shru64((unpack('P', $__astroPHP_M, $t19)[1]), $l13)) | ($l10 << ($l15 & 63))) | $l14) === 0);
if ($t21) { break 2; }
$t22 = (((((__shru64($l10, $l13)) & 0xFFFFFFFF)) & 1) === 0);
if ($t22) { break 4; }
break 2;
} while (false);
$t23 = (((((($l14 & 0xFFFFFFFF)) ^ 1) | ((int)(($l13 !== 0)))) | $l5) === 0);
if ($t23) { break 2; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = $l8;
break 4;
} while (false);
$l5 = 1000;
$l8 = __add64($l8, -1);
break 2;
} while (false);
$l5 = $l5;
$l8 = $l8;
} while (false);
$l6 = ($l5 - ($l6 >> (1 & 31))) & 0xFFFFFFFF;
$l5 = ((__mul32($l6, 656)) + 32800) & 0xFFFFFFFF;
$l7 = $l5 >> (16 & 31);
$l8 = __add64((__mul64($l8, 10)), $l7);
do {
$t24 = (($l5 & 65520) < 656);
if ($t24) { break 1; }
$l1 = $l1;
$l8 = $l8;
break 2;
} while (false);
C1942::f1942($l2, $l12, 0, $l11, 0);
do {
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l9 = __add64((__mul64($l11, $l9)), (unpack('P', $__astroPHP_M, $t25)[1]));
$l4 = (0 - $l4) & 0xFFFFFFFF;
$t26 = (((((__shru64($l9, $l4)) & 0xFFFFFFFF)) & 1) !== ($l6 & 1));
if ($t26) { break 1; }
$l1 = $l1;
$t27 = $l2; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l8 = __sub64($l8, ((((int)(((($l9 << ($l15 & 63)) | (__shru64((unpack('P', $__astroPHP_M, $t27)[1]), (($l4 & 63))))) === 0))) & $l7)));
break 2;
} while (false);
$l1 = $l1;
$l8 = __add64($l8, -1);
} while (false);
$t28 = $l2 + 112; $t29 = 0; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l2 + 104; $t31 = 0; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l2 + 120; $t33 = 0; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$l8 = $l8;
$l9 = (__shru64((__mul64($l8, 28999941890838049)), 8)) | (__mul64($l8, 2377900603251621888));
$l4 = (int)(__ltu64($l9, 184467440738));
$l8 = ($l4) ? $l9 : $l8;
$l9 = ($l8 << (60 & 63)) | (__shru64((__mul64($l8, 182622766329724561)), 4));
$t34 = ($l4) ? 4 : 0;
$l4 = (int)(__ltu64($l9, 1844674407370956));
$l8 = ($l4) ? $l9 : $l8;
$l9 = ($l8 << (62 & 63)) | (__shru64((__mul64($l8, -8116567392432202711)), 2));
$t35 = $t34 | (($l4) ? 2 : 0);
$l4 = (int)(__ltu64($l9, 184467440737095517));
$l8 = ($l4) ? $l9 : $l8;
$l9 = ($l8 << (63 & 63)) | (__shru64((__mul64($l8, -3689348814741910323)), 1));
$t36 = (((($t35 | $l4) << (1 & 31)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l4 = (int)(__ltu64($l9, 1844674407370955162));
$l1 = ($t36 + $l4) & 0xFFFFFFFF;
do {
do {
$l8 = ($l4) ? $l9 : $l8;
$t37 = __ltu64(99999999, $l8);
if ($t37) { break 1; }
$t38 = C1800::f1800(($l8 & 0xFFFFFFFF), ($l2 + 104) & 0xFFFFFFFF);
$l4 = $t38 & 255;
break 2;
} while (false);
$l9 = __divu64($l8, 100000000);
$t39 = C1800::f1800(($l9 & 0xFFFFFFFF), ($l2 + 104) & 0xFFFFFFFF);
$l5 = $t39 & 255;
$l4 = ((($l2 + 104) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF;
$l8 = __add64((__shru64((__mul64((__sub64($l8, (__mul64($l9, 100000000)))), 281474978)), 16)), 1);
$t40 = ((((__shru64($l8, 31)) & 0xFFFFFFFF)) & 510) + 1140507; if ($t40 < 0 || $t40 + 2 > $__astroPHP_N) __oob($t40);
$t41 = $l4; $t42 = (ord($__astroPHP_M[$t40]) | (ord($__astroPHP_M[$t40 + 1]) << 8)); if ($t41 < 0 || $t41 + 2 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255);
$l8 = __mul64(($l8 & 4294967295), 100);
$t43 = ((((__shru64($l8, 31)) & 0xFFFFFFFF)) & 254) + 1140507; if ($t43 < 0 || $t43 + 2 > $__astroPHP_N) __oob($t43);
$t44 = $l4 + 2; $t45 = (ord($__astroPHP_M[$t43]) | (ord($__astroPHP_M[$t43 + 1]) << 8)); if ($t44 < 0 || $t44 + 2 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255);
$l8 = __mul64(($l8 & 4294967292), 100);
$t46 = ((((__shru64($l8, 31)) & 0xFFFFFFFF)) & 254) + 1140507; if ($t46 < 0 || $t46 + 2 > $__astroPHP_N) __oob($t46);
$t47 = $l4 + 4; $t48 = (ord($__astroPHP_M[$t46]) | (ord($__astroPHP_M[$t46 + 1]) << 8)); if ($t47 < 0 || $t47 + 2 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255);
$t49 = ((((__shru64((__mul64(($l8 & 4294967280), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1140507; if ($t49 < 0 || $t49 + 2 > $__astroPHP_N) __oob($t49);
$t50 = $l4 + 6; $t51 = (ord($__astroPHP_M[$t49]) | (ord($__astroPHP_M[$t49 + 1]) << 8)); if ($t50 < 0 || $t50 + 2 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255);
$l4 = ($l5 + 8) & 0xFFFFFFFF;
} while (false);
$l5 = $l4;
$l4 = ($l1 + $l5) & 0xFFFFFFFF;
$l6 = $l5;
do {
do {
do {
do {
do {
do {
do {
$t52 = (__s32($l1) < __s32(0));
if ($t52) { break 1; }
$t53 = (__s32($l4) < __s32(22));
if ($t53) { break 2; }
} while (false);
$l7 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t54 = ($l7 < 21);
if ($t54) { break 2; }
$t55 = ((($l4 + 5) & 0xFFFFFFFF) < 6);
if ($t55) { break 3; }
$t56 = $l2 + 104; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$t57 = $l3; $t58 = ord($__astroPHP_M[$t56]); if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
$t59 = ($l5 !== 1);
if ($t59) { break 4; }
$l1 = ($l3 + 1) & 0xFFFFFFFF;
break 5;
} while (false);
do {
$t60 = ($l5 === 0);
if ($t60) { break 1; }
__copy($__astroPHP_M, $l3, ($l2 + 104) & 0xFFFFFFFF, $l6);
} while (false);
$l5 = ($l3 + $l5) & 0xFFFFFFFF;
do {
$t61 = (__s32($l1) >= __s32(1));
if ($t61) { break 1; }
$l1 = $l5;
break 6;
} while (false);
do {
$t62 = ($l1 === 0);
if ($t62) { break 1; }
__fill($__astroPHP_M, $l5, 48, $l1);
} while (false);
$l1 = ($l3 + $l4) & 0xFFFFFFFF;
break 5;
} while (false);
do {
$t63 = ($l4 === 0);
if ($t63) { break 1; }
__copy($__astroPHP_M, $l3, ($l2 + 104) & 0xFFFFFFFF, $l4);
} while (false);
$l5 = ($l3 + $l4) & 0xFFFFFFFF;
$t64 = $l5; $t65 = 46; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
do {
$l3 = (0 - $l1) & 0xFFFFFFFF;
$t66 = ($l3 === 0);
if ($t66) { break 1; }
__copy($__astroPHP_M, $l5, ((($l2 + 104) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF, $l3);
} while (false);
$l1 = ($l5 - $l1) & 0xFFFFFFFF;
break 4;
} while (false);
$t67 = $l3; $t68 = 11824; if ($t67 < 0 || $t67 + 2 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255);
$l1 = ($l3 + 2) & 0xFFFFFFFF;
do {
do {
$t69 = (__s32($l4) <= __s32(4294967295));
if ($t69) { break 1; }
$l1 = $l1;
break 2;
} while (false);
do {
$l7 = (0 - $l4) & 0xFFFFFFFF;
$t70 = ($l7 === 0);
if ($t70) { break 1; }
__fill($__astroPHP_M, $l1, 48, $l7);
} while (false);
$l1 = ((($l3 - $l4) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
} while (false);
$l1 = $l1;
do {
$t71 = ($l5 === 0);
if ($t71) { break 1; }
__copy($__astroPHP_M, $l1, ($l2 + 104) & 0xFFFFFFFF, $l6);
} while (false);
$l1 = ($l1 + $l5) & 0xFFFFFFFF;
break 3;
} while (false);
$t72 = $l3 + 1; $t73 = 46; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
$l1 = ($l3 + 2) & 0xFFFFFFFF;
do {
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t74 = ($l5 === 0);
if ($t74) { break 1; }
__copy($__astroPHP_M, $l1, (($l2 + 104) & 0xFFFFFFFF) | 1, $l5);
} while (false);
$l1 = ($l1 + $l5) & 0xFFFFFFFF;
} while (false);
$l1 = $l1;
$t75 = $l1; $t76 = 101; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255);
$t77 = $l1 + 1; $t78 = ((__s32($l4) > __s32(0))) ? 43 : 45; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255);
do {
$l4 = (__s32($l7) >> (31 & 31)) & 0xFFFFFFFF;
$l4 = (($l7 ^ $l4) - $l4) & 0xFFFFFFFF;
$t79 = (__s32($l4) > __s32(99));
if ($t79) { break 1; }
do {
$t80 = (__s32($l4) > __s32(9));
if ($t80) { break 1; }
$t81 = $l1 + 2; $t82 = ($l4 + 48) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$l1 = ($l1 + 3) & 0xFFFFFFFF;
break 3;
} while (false);
$t83 = ((($l4 << (1 & 31)) & 0xFFFFFFFF) & 510) + 1140507; if ($t83 < 0 || $t83 + 2 > $__astroPHP_N) __oob($t83);
$t84 = $l1 + 2; $t85 = (ord($__astroPHP_M[$t83]) | (ord($__astroPHP_M[$t83 + 1]) << 8)); if ($t84 < 0 || $t84 + 2 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
break 2;
} while (false);
$l5 = __mul32($l4, 6554);
$t86 = $l1 + 4; $t87 = ((((__mul32(($l5 >> (16 & 31)), 246)) + $l4) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$t88 = (((($l5 >> (15 & 31)) & 510) + 1140507) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 2 > $__astroPHP_N) __oob($t88);
$t89 = $l1 + 2; $t90 = (ord($__astroPHP_M[$t88]) | (ord($__astroPHP_M[$t88 + 1]) << 8)); if ($t89 < 0 || $t89 + 2 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255);
$l1 = ($l1 + 5) & 0xFFFFFFFF;
} while (false);
$l1 = $l1;
} while (false);
$__astroPHP_G0 = ($l2 + 128) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
