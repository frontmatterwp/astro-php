<?php
namespace AstroPHP\Internal\Generated;
function f3026($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l8 = unpack('q', pack('e', $l0))[1];
$l9 = $l8;
do {
$l4 = (((__shru64($l8, 52)) & 0xFFFFFFFF)) & 2047;
$t0 = $l4;
if ($t0) { break 1; }
$l9 = unpack('q', pack('e', ($l0 * (9.223372036854776E+18))))[1];
$l4 = (((__shru64($l9, 52)) & 0xFFFFFFFF)) & 2047;
$l4 = ($l4) ? (($l4 + 4294967233) & 0xFFFFFFFF) : 2048;
} while (false);
$l10 = unpack('q', pack('e', $l1))[1];
$l11 = $l10;
do {
$l5 = (((__shru64($l10, 52)) & 0xFFFFFFFF)) & 2047;
$t1 = $l5;
if ($t1) { break 1; }
$l11 = unpack('q', pack('e', ($l1 * (9.223372036854776E+18))))[1];
$l6 = (((__shru64($l11, 52)) & 0xFFFFFFFF)) & 2047;
$l5 = ($l6) ? (($l6 + 4294967233) & 0xFFFFFFFF) : 2048;
} while (false);
$l12 = unpack('q', pack('e', $l2))[1];
$l13 = $l12;
do {
$l6 = (((__shru64($l12, 52)) & 0xFFFFFFFF)) & 2047;
$t2 = $l6;
if ($t2) { break 1; }
$l13 = unpack('q', pack('e', ($l2 * (9.223372036854776E+18))))[1];
$l6 = (((__shru64($l13, 52)) & 0xFFFFFFFF)) & 2047;
$l6 = ($l6) ? (($l6 + 4294967233) & 0xFFFFFFFF) : 2048;
} while (false);
do {
do {
do {
$t3 = (__s32($l4) > __s32(2046));
if ($t3) { break 1; }
$t4 = (__s32($l5) < __s32(2047));
if ($t4) { break 2; }
} while (false);
$l0 = ($l0 * $l1) + $l2;
break 2;
} while (false);
$l7 = ($l6 + 4294966220) & 0xFFFFFFFF;
do {
do {
do {
$t5 = (__s32($l6) > __s32(2046));
if ($t5) { break 1; }
$l14 = (($l13 << (1 & 63)) & 9007199254740990) | 9007199254740992;
$l13 = 0;
f3028($l3, (($l11 << (1 & 63)) & 9007199254740990) | 9007199254740992, 0, (($l9 << (1 & 63)) & 9007199254740990) | 9007199254740992, 0);
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l15 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l3; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l11 = unpack('P', $__astroPHP_M, $t7)[1];
do {
$l5 = ((($l4 + $l5) & 0xFFFFFFFF) + 4294965144) & 0xFFFFFFFF;
$l4 = ($l7 - $l5) & 0xFFFFFFFF;
$t8 = (__s32($l4) > __s32(0));
if ($t8) { break 1; }
do {
$t9 = ($l7 !== $l5);
if ($t9) { break 1; }
$l9 = $l14;
$l5 = $l7;
break 5;
} while (false);
do {
$l6 = (0 - $l4) & 0xFFFFFFFF;
$t10 = ($l6 <= 63);
if ($t10) { break 1; }
$l9 = 1;
break 5;
} while (false);
$l13 = 0;
$l9 = (__shru64($l14, $l6)) | (((int)((($l14 << ($l4 & 63)) !== 0))));
break 4;
} while (false);
do {
do {
$t11 = ($l4 < 64);
if ($t11) { break 1; }
$l5 = ($l6 + 4294966156) & 0xFFFFFFFF;
$l6 = ($l4 + 4294967232) & 0xFFFFFFFF;
$t12 = $l6;
if ($t12) { break 2; }
break 4;
} while (false);
$l9 = $l14 << ($l4 & 63);
$l13 = __shru64($l14, (((64 - $l4) & 0xFFFFFFFF)));
break 4;
} while (false);
do {
$t13 = ($l4 <= 127);
if ($t13) { break 1; }
$l11 = 1;
$l15 = 0;
break 3;
} while (false);
$l9 = 0;
$l13 = ((128 - $l4) & 0xFFFFFFFF);
$l16 = $l6;
$l11 = ($l15 << ($l13 & 63)) | (__shru64($l11, $l16));
$l11 = $l11 | (((int)((($l11 << ($l13 & 63)) !== 0))));
$l15 = __shru64($l15, $l16);
$l13 = $l14;
break 3;
} while (false);
$l0 = (($l7 === 971)) ? $l2 : ($l0 * $l1);
break 3;
} while (false);
$l9 = 0;
$l13 = $l14;
} while (false);
do {
do {
do {
do {
do {
do {
$l8 = $l10 ^ $l8;
$l4 = (int)(($l8 > -1));
$t14 = ((int)(($l12 < 0))) ^ $l4;
if ($t14) { break 1; }
$l10 = __sub64((__sub64($l15, $l13)), (((int)(__ltu64($l11, $l9)))));
$l7 = (int)(($l10 > -1));
$l6 = ($l7) ? ((int)(($l8 < 0))) : $l4;
$l8 = __sub64($l11, $l9);
$l8 = ($l7) ? $l8 : (__sub64(0, $l8));
$l10 = ($l7) ? $l10 : (__sub64(((($l11 !== $l9)) ? -1 : 0), $l10));
$t15 = (((int)(($l10 === 0))) === 0);
if ($t15) { break 2; }
$t16 = (((int)(($l8 === 0))) === 0);
if ($t16) { break 3; }
$l0 = ($l0 * $l1) + $l2;
break 7;
} while (false);
$l6 = ((__shru64($l8, 63)) & 0xFFFFFFFF);
$l8 = __add64($l9, $l11);
$l10 = __add64((__add64($l13, $l15)), (((int)(__ltu64($l8, $l9)))));
} while (false);
$l12 = __clz64($l10);
$l9 = __add64($l12, -1);
$l8 = (($l10 << ($l9 & 63)) | (__shru64($l8, (__sub64(1, $l12))))) | (((int)((($l8 << ($l9 & 63)) !== 0))));
$l4 = ((($l5 - (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 65) & 0xFFFFFFFF;
$t17 = ($l6 === 0);
if ($t17) { break 2; }
break 3;
} while (false);
$l10 = __clz64($l8);
$l7 = ((($l10 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
do {
$t18 = ($l10 === 0);
if ($t18) { break 1; }
$l4 = ($l5 - $l7) & 0xFFFFFFFF;
$l8 = $l8 << ($l7 & 63);
$t19 = $l6;
if ($t19) { break 3; }
break 2;
} while (false);
$l8 = ($l8 & 1) | (__shru64($l8, 1));
$l4 = ($l5 - $l7) & 0xFFFFFFFF;
$t20 = $l6;
if ($t20) { break 2; }
} while (false);
$l6 = 0;
$l10 = $l8;
break 2;
} while (false);
$l10 = __sub64(0, $l8);
$l6 = 1;
} while (false);
$l0 = (float)$l10;
do {
do {
do {
do {
$t21 = (__s32($l4) >= __s32(4294966212));
if ($t21) { break 1; }
$t22 = ($l4 === 4294966211);
if ($t22) { break 3; }
$l8 = (((($l8 & 1023) === 0)) ? 0 : 1024) | ($l8 & -1024);
$l0 = ((float)(($l6) ? (__sub64(0, $l8)) : $l8)) * (2.004168360008973E-292);
$t23 = ($l4 <= 4294965304);
if ($t23) { break 2; }
$l4 = ($l4 + 969) & 0xFFFFFFFF;
break 4;
} while (false);
do {
$t24 = (__s32($l4) > __s32(1023));
if ($t24) { break 1; }
$t25 = (__s32($l4) > __s32(4294966273));
if ($t25) { break 4; }
$l4 = ($l4 + 969) & 0xFFFFFFFF;
$l0 = $l0 * (2.004168360008973E-292);
break 4;
} while (false);
$l4 = ($l4 + 4294966273) & 0xFFFFFFFF;
$l0 = $l0 * (8.98846567431158E+307);
break 3;
} while (false);
$l4 = ($l4 + 1938) & 0xFFFFFFFF;
$l0 = $l0 * (2.004168360008973E-292);
break 2;
} while (false);
do {
do {
do {
$l2 = ($l6) ? (-9.223372036854776E+18) : (9.223372036854776E+18);
$t26 = ($l2 == $l0);
if ($t26) { break 1; }
$t27 = (((int)((($l8 & 2047) === 0))) === 0);
if ($t27) { break 2; }
break 3;
} while (false);
$l0 = __copysign((2.2250738585072014E-308), $l0);
break 4;
} while (false);
$l8 = ((__shru64($l8, 1)) | ($l8 & 1)) | 4611686018427387904;
$l0 = (float)(($l6) ? (__sub64(0, $l8)) : $l8);
$l0 = ($l0 + $l0) - $l2;
} while (false);
$l0 = $l0 * (2.004168360008973E-292);
$l4 = 4294967180;
} while (false);
$l0 = $l0 * (unpack('e', pack('q', (((($l4 + 1023) & 0xFFFFFFFF)) << (52 & 63))))[1]);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3027($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f3026($l0, $l1, $l2);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f3028($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = $l3 & 4294967295;
$l6 = $l1 & 4294967295;
$l7 = __mul64($l5, $l6);
$l8 = __shru64($l3, 32);
$l6 = __mul64($l8, $l6);
$l9 = __shru64($l1, 32);
$l5 = __add64($l6, (__mul64($l5, $l9)));
$l10 = __add64($l7, ($l5 << (32 & 63)));
$t0 = $l0; $t1 = $l10; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
$t2 = $l0 + 8; $t3 = __add64((__add64((__add64((__mul64($l8, $l9)), (((((int)(__ltu64($l5, $l6)))) << (32 & 63)) | (__shru64($l5, 32))))), (((int)(__ltu64($l10, $l7)))))), (__add64((__mul64($l4, $l1)), (__mul64($l3, $l2))))); if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

