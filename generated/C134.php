<?php
namespace AstroPHP\Internal\Generated;
final class C134 {
public static function f134($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 176) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1; $t1 = 45; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$l9 = unpack('q', pack('e', $l0))[1];
$l10 = $l9 & 4503599627370495;
$l3 = ($l1 + (((__shru64($l9, 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$l11 = (__shru64($l9, 52)) & 2047;
$t2 = ($l11 !== 0);
if ($t2) { break 1; }
$t3 = ($l10 === 0);
if ($t3) { break 2; }
$l10 = $l10 << (5 & 63);
C1942::f1942(($l2 + 48) & 0xFFFFFFFF, $l10, 0, -218939024818557886, 0);
C1942::f1942(($l2 + 32) & 0xFFFFFFFF, $l10, 0, 5076293469440235445, 0);
$t4 = $l2 + 40; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l10 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l11 = __add64($l10, (unpack('P', $__astroPHP_M, $t5)[1]));
$t6 = $l2 + 56; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l12 = __add64((((int)(__ltu64($l11, $l10)))), (unpack('P', $__astroPHP_M, $t6)[1]));
$l10 = ($l12 << (58 & 63)) | (__shru64($l11, 6));
C1942::f1942(($l2 + 16) & 0xFFFFFFFF, $l10, 0, 10, 0);
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l11 = unpack('P', $__astroPHP_M, $t8)[1];
$l9 = ($l9 & 1) ^ 4556951262222748433;
$l1 = (int)(__ltu64(($l10 ^ -1), $l9));
$l9 = __add64((($l1) ? 0 : ((__ltu64($l10, $l9)) ? 0 : ((($l10 === 4611686018427387904)) ? 2 : (__add64((unpack('P', $__astroPHP_M, $t7)[1]), (((int)(__ltu64((__add64($l11, -9223372036854775802)), $l11))))))))), (__mul64((__add64((__shru64($l12, 6)), $l1)), 10)));
$t9 = ($l9 <= 999999999999999);
if ($t9) { break 3; }
$l11 = $l9;
$l4 = 4294966972;
break 4;
} while (false);
$l12 = $l10 | 4503599627370496;
$l4 = ($l11 & 0xFFFFFFFF);
$l5 = ($l4 + 4294966221) & 0xFFFFFFFF;
$l1 = __mul32($l5, 315653);
do {
do {
$t10 = ($l10 !== 0);
if ($t10) { break 1; }
$l6 = (__s32((($l1 + 4294836224) & 0xFFFFFFFF)) >> (20 & 31)) & 0xFFFFFFFF;
$l1 = (($l6 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF;
$t11 = (($l1 + 1073680) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l10 = unpack('P', $__astroPHP_M, $t11)[1];
$l4 = (((((__mul32($l6, 16559509)) + 16559509) & 0xFFFFFFFF) >> (16 & 31)) + $l5) & 0xFFFFFFFF;
$l9 = $l12 << (((($l4 + 7) & 0xFFFFFFFF)) & 63);
C1942::f1942(($l2 + 112) & 0xFFFFFFFF, $l10, 0, $l9, 0);
$t12 = (($l1 + 1073688) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
C1942::f1942(($l2 + 96) & 0xFFFFFFFF, unpack('P', $__astroPHP_M, $t12)[1], 0, $l9, 0);
$t13 = $l2 + 104; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l9 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l2 + 112; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l11 = __add64($l9, (unpack('P', $__astroPHP_M, $t14)[1]));
$t15 = $l2 + 120; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l12 = __add64((((int)(__ltu64($l11, $l9)))), (unpack('P', $__astroPHP_M, $t15)[1]));
$l9 = ($l12 << (58 & 63)) | (__shru64($l11, 6));
C1942::f1942(($l2 + 80) & 0xFFFFFFFF, $l9, 0, 10, 0);
$l10 = __shru64($l10, (((0 - $l4) & 0xFFFFFFFF)));
$l11 = __shru64($l10, 1);
C1942::f1942(($l2 + 64) & 0xFFFFFFFF, __sub64($l9, $l11), 0, 10, 0);
$l5 = (int)(__ltu64(($l9 ^ -1), $l10));
$l1 = $l5 | ((int)(__ltu64($l9, $l11)));
$t16 = $l2 + 88; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 80; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l9 = unpack('P', $__astroPHP_M, $t17)[1];
$l4 = __s8_32((((__add64((unpack('P', $__astroPHP_M, $t16)[1]), (((int)(__ltu64((__add64($l9, 9223372036854775806)), $l9)))))) & 0xFFFFFFFF)) & 255);
$t18 = $l2 + 72; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 64; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l9 = unpack('P', $__astroPHP_M, $t19)[1];
$l7 = __s8_32((((__add64((unpack('P', $__astroPHP_M, $t18)[1]), (((int)(__ltu64((__add64($l9, -2)), $l9)))))) & 0xFFFFFFFF)) & 255);
$l4 = ((__s32($l4) > __s32($l7))) ? $l4 : $l7;
$l6 = $l6;
$l9 = __add64((__shru64($l12, 6)), $l5);
break 2;
} while (false);
$t20 = $l4 + 1061824; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l4 = ord($__astroPHP_M[$t20]);
$l10 = $l12 << ($l4 & 63);
$l5 = (__s32($l1) >> (20 & 31)) & 0xFFFFFFFF;
$l1 = (($l5 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF;
$t21 = (($l1 + 1073680) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l11 = unpack('P', $__astroPHP_M, $t21)[1];
C1942::f1942(($l2 + 160) & 0xFFFFFFFF, $l10, 0, $l11, 0);
$t22 = (($l1 + 1073688) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
C1942::f1942(($l2 + 144) & 0xFFFFFFFF, $l10, 0, unpack('P', $__astroPHP_M, $t22)[1], 0);
$t23 = $l2 + 152; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l10 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = $l2 + 160; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l12 = __add64($l10, (unpack('P', $__astroPHP_M, $t24)[1]));
$t25 = $l2 + 168; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l13 = __add64((((int)(__ltu64($l12, $l10)))), (unpack('P', $__astroPHP_M, $t25)[1]));
$l10 = ($l13 << (58 & 63)) | (__shru64($l12, 6));
C1942::f1942(($l2 + 128) & 0xFFFFFFFF, $l10, 0, 10, 0);
$l9 = __add64((__shru64($l11, (((7 - $l4) & 0xFFFFFFFF)))), (($l9 ^ -1) & 1));
$l7 = (int)(__ltu64(($l10 ^ -1), $l9));
$l1 = $l7 | ((int)(__ltu64($l10, $l9)));
$t26 = $l2 + 136; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l2 + 128; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l9 = unpack('P', $__astroPHP_M, $t27)[1];
$l4 = (($l10 === 4611686018427387904)) ? 2 : (((__add64((unpack('P', $__astroPHP_M, $t26)[1]), (((int)(__ltu64((__add64($l9, -9223372036854775802)), $l9)))))) & 0xFFFFFFFF));
$l6 = $l5;
$l9 = __add64((__shru64($l13, 6)), $l7);
} while (false);
$l1 = $l1 ^ 1;
$l5 = $l4;
$l9 = $l9;
$l4 = $l6;
break 4;
} while (false);
$t28 = $l3 + 2; $t29 = 48; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = $l3; $t31 = 11824; if ($t30 < 0 || $t30 + 2 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255);
$l1 = ($l3 + 3) & 0xFFFFFFFF;
break 4;
} while (false);
$l1 = 4294966972;
$l10 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = __mul64($l10, 10);
$l11 = $l9;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = $l1;
$l1 = $l1;
$l10 = $l9;
$t32 = ($l9 < 1000000000000000);
if ($t32) { continue 1; }
break;
}
} while (false);
$l9 = $l11;
C1942::f1942($l2, $l9, 0, 1844674407370955162, 0);
$t33 = $l2 + 8; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l10 = unpack('P', $__astroPHP_M, $t33)[1];
$l9 = __add64((__mul64($l10, -10)), $l9);
$l1 = (int)(($l9 !== 0));
$l5 = ($l9 & 0xFFFFFFFF);
$l9 = $l10;
$l4 = $l4;
} while (false);
$l6 = $l5;
$l7 = $l1;
$l10 = $l9;
$l12 = __divu64($l10, 100000000);
$l9 = $l12 & 4294967295;
$l9 = __add64((__mul64((__shru64((__mul64($l9, 109951163)), 40)), 4294957296)), $l9);
$l9 = __add64((__mul64(((__shru64((__mul64($l9, 5243)), 19)) & 545460846719), 65436)), $l9);
$l9 = __add64((__mul64(((__shru64((__mul64($l9, 103)), 10)) & 4222189076152335), 246)), $l9);
$l11 = ((($l9 << (56 & 63)) | (($l9 & 65280) << (40 & 63))) | ((($l9 & 16711680) << (24 & 63)) | (($l9 & 4278190080) << (8 & 63)))) | ((((__shru64($l9, 8)) & 4278190080) | ((__shru64($l9, 24)) & 16711680)) | (((__shru64($l9, 40)) & 65280) | (__shru64($l9, 56))));
$t34 = $l4;
$l4 = (int)(($l10 > 999999999999999));
$l1 = ((($t34 + $l4) & 0xFFFFFFFF) + 15) & 0xFFFFFFFF;
do {
do {
$l9 = __sub64($l10, (__mul64($l12, 100000000)));
$t35 = ($l9 !== 0);
if ($t35) { break 1; }
$l9 = 3472328296227680304;
$l8 = ((70 - (((__clz64((($l11 << (1 & 63)) | 1))) & 0xFFFFFFFF))) & 0xFFFFFFFF) >> (3 & 31);
break 2;
} while (false);
$l9 = __add64((__mul64((__shru64((__mul64($l9, 109951163)), 40)), 4294957296)), $l9);
$l9 = __add64((__mul64(((__shru64((__mul64($l9, 5243)), 19)) & 545460846719), 65436)), $l9);
$l9 = __add64((__mul64(((__shru64((__mul64($l9, 103)), 10)) & 4222189076152335), 246)), $l9);
$l10 = ((($l9 << (56 & 63)) | (($l9 & 65280) << (40 & 63))) | ((($l9 & 16711680) << (24 & 63)) | (($l9 & 4278190080) << (8 & 63)))) | ((((__shru64($l9, 8)) & 4278190080) | ((__shru64($l9, 24)) & 16711680)) | (((__shru64($l9, 40)) & 65280) | (__shru64($l9, 56))));
$l9 = __add64($l10, 3472328296227680304);
$l8 = ((((70 - (((__clz64((($l10 << (1 & 63)) | 1))) & 0xFFFFFFFF))) & 0xFFFFFFFF) >> (3 & 31)) + 8) & 0xFFFFFFFF;
} while (false);
$l5 = ($l3 + $l4) & 0xFFFFFFFF;
$t36 = $l5 + 16; $t37 = ($l6 + 48) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$t38 = $l5 + 8; $t39 = $l9; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l5; $t41 = __add64($l11, 3472328296227680304); if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$l5 = ((($l7) ? 17 : $l8) + $l4) & 0xFFFFFFFF;
$l4 = ($l5 + 4294967295) & 0xFFFFFFFF;
do {
$t42 = ((($l1 + 5) & 0xFFFFFFFF) < 21);
if ($t42) { break 1; }
$t43 = $l3 + 1; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l5 = ord($__astroPHP_M[$t43]);
$t44 = $l3 + 1; $t45 = 46; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l3; $t47 = $l5; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$l3 = ((($l3 + $l4) & 0xFFFFFFFF) + ((int)(($l4 > 1)))) & 0xFFFFFFFF;
$t48 = (((($l1 << (3 & 31)) & 0xFFFFFFFF) + 1066464) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l9 = unpack('P', $__astroPHP_M, $t48)[1];
$t49 = $l3; $t50 = $l9; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = (($l3 + 4) & 0xFFFFFFFF); $t52 = __shru64($l9, 32); if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$l1 = ($l3 + (((__shru64($l9, 48)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
$t53 = (__s32((($l5 + 4294967294) & 0xFFFFFFFF)) <= __s32($l1));
if ($t53) { break 1; }
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t54 = (__s32($l1) > __s32(4294967295));
if ($t54) { break 2; }
$l1 = (1 - $l1) & 0xFFFFFFFF;
$l5 = ($l3 + $l1) & 0xFFFFFFFF;
do {
$t55 = ($l4 === 0);
if ($t55) { break 1; }
__copy($__astroPHP_M, $l5, $l6, $l4);
} while (false);
do {
$t56 = ($l1 === 0);
if ($t56) { break 1; }
__fill($__astroPHP_M, $l3, 48, $l1);
} while (false);
$t57 = $l3 + 1; $t58 = 46; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
$l1 = ($l5 + $l4) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t59 = ($l4 === 0);
if ($t59) { break 1; }
__copy($__astroPHP_M, $l3, ($l3 + 1) & 0xFFFFFFFF, $l4);
} while (false);
do {
$l5 = ($l1 + 3) & 0xFFFFFFFF;
$l6 = ($l5 - $l4) & 0xFFFFFFFF;
$t60 = ($l6 === 0);
if ($t60) { break 1; }
__fill($__astroPHP_M, ($l3 + $l4) & 0xFFFFFFFF, 48, $l6);
} while (false);
$t61 = (((($l3 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t62 = 46; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
$l1 = ($l3 + $l5) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t63 = ($l1 === 0);
if ($t63) { break 1; }
__copy($__astroPHP_M, $l3, $l6, $l1);
} while (false);
$t64 = (($l3 + $l1) & 0xFFFFFFFF); $t65 = 46; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$l1 = ($l3 + $l5) & 0xFFFFFFFF;
} while (false);
$__astroPHP_G0 = ($l2 + 176) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
