<?php
namespace AstroValidation;
function f2978($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__hbM, $__hbN;
global $__hbG0;
$l11 = 0;
$l11 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l11;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]) + 12; if ($t2 + 4 > $__hbN) __oob($t2);
global $__hbT;
$t3 = ($__hbT[unpack('V', $__hbM, $t2)[1]])(unpack('V', $__hbM, $t0)[1], $l1, $l2);
$l2 = $t3;
$t4 = $l11 + 13; $t5 = 0; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l11 + 12; $t7 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l11 + 8; $t9 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = f2969(($l11 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t11 = f2969($t10, $l7, $l8, $l9, $l10);
$l10 = $t11;
$t12 = $l11 + 13; if ($t12 + 1 > $__hbN) __oob($t12);
$l2 = ord($__hbM[$t12]);
$t13 = $l11 + 12; if ($t13 + 1 > $__hbN) __oob($t13);
$l1 = ord($__hbM[$t13]);
$l0 = $l2 | $l1;
do {
$t14 = ($l2 !== 1);
if ($t14) { break 1; }
$t15 = $l1 & 1;
if ($t15) { break 1; }
do {
$t16 = $l10; if ($t16 + 4 > $__hbN) __oob($t16);
$l0 = unpack('V', $__hbM, $t16)[1];
$t17 = $l0 + 10; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = (ord($__hbM[$t17])) & 128;
if ($t18) { break 1; }
$t19 = $l0; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l0 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = (unpack('V', $__hbM, $t20)[1]) + 12; if ($t21 + 4 > $__hbN) __oob($t21);
global $__hbT;
$t22 = ($__hbT[unpack('V', $__hbM, $t21)[1]])(unpack('V', $__hbM, $t19)[1], 1145741, 2);
$l0 = $t22;
break 2;
} while (false);
$t23 = $l0; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l0 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = (unpack('V', $__hbM, $t24)[1]) + 12; if ($t25 + 4 > $__hbN) __oob($t25);
global $__hbT;
$t26 = ($__hbT[unpack('V', $__hbM, $t25)[1]])(unpack('V', $__hbM, $t23)[1], 1145723, 1);
$l0 = $t26;
} while (false);
$__hbG0 = ($l11 + 16) & 0xFFFFFFFF;
return $l0 & 1;
}

function f2979($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = (($l3 & 402653184) === 0);
if ($t1) { break 1; }
do {
do {
do {
do {
do {
$t2 = (($l3 & 268435456) === 0);
if ($t2) { break 1; }
$t3 = $l0 + 14; if ($t3 + 2 > $__hbN) __oob($t3);
$l4 = (ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8));
$t4 = $l4;
if ($t4) { break 2; }
$l2 = 0;
break 3;
} while (false);
do {
$t5 = ($l2 < 16);
if ($t5) { break 1; }
$t6 = f2974($l1, $l2);
$l5 = $t6;
break 5;
} while (false);
do {
$t7 = $l2;
if ($t7) { break 1; }
$l5 = 0;
break 5;
} while (false);
$l6 = $l2 & 3;
$l7 = 0;
$l5 = 0;
do {
$t8 = ($l2 < 4);
if ($t8) { break 1; }
$l4 = $l2 & 12;
$l5 = 0;
$l7 = 0;
while (true) {
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
$t9 = $l8; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = (($l8 + 1) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = (($l8 + 2) & 0xFFFFFFFF); if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = (($l8 + 3) & 0xFFFFFFFF); if ($t12 + 1 > $__hbN) __oob($t12);
$l5 = ((((((($l5 + ((int)((__s32((__s8_32(ord($__hbM[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t10])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t11])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t12])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t13 = ($l4 !== $l7);
if ($t13) { continue 1; }
break;
}
$t14 = ($l6 === 0);
if ($t14) { break 5; }
} while (false);
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
while (true) {
$t15 = $l8; if ($t15 + 1 > $__hbN) __oob($t15);
$l5 = ($l5 + ((int)((__s32((__s8_32(ord($__hbM[$t15])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t16 = $l6;
if ($t16) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l1 + $l2) & 0xFFFFFFFF;
$l2 = 0;
$l8 = $l1;
$l6 = $l4;
while (true) {
$l5 = $l8;
$t17 = ($l5 === $l7);
if ($t17) { break 3; }
do {
do {
$t18 = $l5; if ($t18 + 1 > $__hbN) __oob($t18);
$l8 = __s8_32(ord($__hbM[$t18]));
$t19 = (__s32($l8) <= __s32(4294967295));
if ($t19) { break 1; }
$l8 = ($l5 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t20 = ($l8 >= 4294967264);
if ($t20) { break 1; }
$l8 = ($l5 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = ($l5 + ((($l8 > 4294967279)) ? 4 : 3)) & 0xFFFFFFFF;
} while (false);
$l2 = ((($l8 - $l5) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t21 = $l6;
if ($t21) { continue 1; }
break;
}
} while (false);
$l6 = 0;
} while (false);
$l5 = ($l4 - $l6) & 0xFFFFFFFF;
} while (false);
$t22 = $l0 + 12; if ($t22 + 2 > $__hbN) __oob($t22);
$l8 = (ord($__hbM[$t22]) | (ord($__hbM[$t22 + 1]) << 8));
$t23 = ($l5 >= $l8);
if ($t23) { break 1; }
$l9 = ($l8 - $l5) & 0xFFFFFFFF;
$l4 = 0;
do {
do {
do {
$t24 = ($l3 >> (29 & 31)) & 3;
if ($t24 === 0) { break 3; } elseif ($t24 === 1) { break 1; } elseif ($t24 === 2) { break 2; } elseif ($t24 === 3) { break 3; } else { break 3; }
} while (false);
$l4 = $l9;
break 2;
} while (false);
$l4 = ($l9 & 65534) >> (1 & 31);
} while (false);
$l6 = $l3 & 2097151;
$t25 = $l0 + 4; if ($t25 + 4 > $__hbN) __oob($t25);
$l10 = unpack('V', $__hbM, $t25)[1];
$t26 = $l0; if ($t26 + 4 > $__hbN) __oob($t26);
$l8 = unpack('V', $__hbM, $t26)[1];
do {
$l7 = $l4 & 65535;
$t27 = ($l7 === 0);
if ($t27) { break 1; }
$t28 = $l10 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$l3 = unpack('V', $__hbM, $t28)[1];
$l5 = 0;
$l0 = 1;
while (true) {
global $__hbT;
$t29 = ($__hbT[$l3])($l8, $l6);
$t30 = $t29;
if ($t30) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t31 = (($l5 & 65535) < $l7);
if ($t31) { continue 1; }
break;
}
} while (false);
do {
$t32 = $l10 + 12; if ($t32 + 4 > $__hbN) __oob($t32);
global $__hbT;
$t33 = ($__hbT[unpack('V', $__hbM, $t32)[1]])($l8, $l1, $l2);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t35 = (($l9 & 65535) !== ($l4 & 65535));
if ($t35) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t36 = $l10 + 16; if ($t36 + 4 > $__hbN) __oob($t36);
$l2 = unpack('V', $__hbM, $t36)[1];
$l5 = 0;
$l7 = (($l9 - $l4) & 0xFFFFFFFF) & 65535;
while (true) {
global $__hbT;
$t37 = ($__hbT[$l2])($l8, $l6);
$l0 = $t37;
$t38 = $l0;
if ($t38) { break 3; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t39 = (($l5 & 65535) >= $l7);
if ($t39) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l0; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l0 + 4; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = (unpack('V', $__hbM, $t41)[1]) + 12; if ($t42 + 4 > $__hbN) __oob($t42);
global $__hbT;
$t43 = ($__hbT[unpack('V', $__hbM, $t42)[1]])(unpack('V', $__hbM, $t40)[1], $l1, $l2);
$l0 = $t43;
} while (false);
return $l0;
}

function f2980($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]) + 12; if ($t2 + 4 > $__hbN) __oob($t2);
global $__hbT;
$t3 = ($__hbT[unpack('V', $__hbM, $t2)[1]])(unpack('V', $__hbM, $t0)[1], $l1, $l2);
return $t3;
}

function f2981($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) !== 1);
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
f2958($l3, unpack('V', $__hbM, $t3)[1], $l1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(0, $l3, $l1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2982($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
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
do {
do {
do {
$t0 = $l4;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } else { break 3; }
} while (false);
$t1 = $l0 + 60; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 56; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 52; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 48; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 14; $t10 = 0; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l0 + 12; $t12 = 257; if ($t11 + 2 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255);
$t13 = $l0 + 8; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = 0; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
return;
} while (false);
$t17 = $l0 + 60; $t18 = 1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 56; $t20 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 52; $t22 = $l2; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 48; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 8; $t26 = $l2; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = 1; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l3; if ($t29 + 1 > $__hbN) __oob($t29);
$t30 = $l0 + 12; $t31 = ord($__hbM[$t29]); if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
return;
} while (false);
$l5 = 1;
$l6 = 1;
$l7 = 0;
$l8 = 1;
$l9 = 0;
while (true) {
do {
do {
$l10 = ($l9 + $l7) & 0xFFFFFFFF;
$t32 = ($l10 >= $l4);
if ($t32) { break 1; }
do {
$t33 = (($l3 + $l5) & 0xFFFFFFFF); if ($t33 + 1 > $__hbN) __oob($t33);
$l5 = (ord($__hbM[$t33])) & 255;
$t34 = (($l3 + $l10) & 0xFFFFFFFF); if ($t34 + 1 > $__hbN) __oob($t34);
$l10 = ord($__hbM[$t34]);
$t35 = ($l5 < $l10);
if ($t35) { break 1; }
do {
$t36 = ($l5 === $l10);
if ($t36) { break 1; }
$l8 = 1;
$l7 = 0;
$l9 = $l6;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$l10 = (int)(($l5 === $l8));
$l7 = ($l10) ? 0 : $l5;
$l6 = ((($l10) ? $l5 : 0) + $l6) & 0xFFFFFFFF;
break 3;
} while (false);
$l6 = ((($l6 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l8 = ($l6 - $l9) & 0xFFFFFFFF;
$l7 = 0;
break 2;
} while (false);
f2967($l10, $l4, 1146620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l6 + $l7) & 0xFFFFFFFF;
$t37 = ($l5 < $l4);
if ($t37) { continue 1; }
break;
}
$l5 = 1;
$l6 = 1;
$l7 = 0;
$l11 = 1;
$l12 = 0;
while (true) {
do {
do {
do {
$l10 = ($l12 + $l7) & 0xFFFFFFFF;
$t38 = ($l10 >= $l4);
if ($t38) { break 1; }
$t39 = (($l3 + $l5) & 0xFFFFFFFF); if ($t39 + 1 > $__hbN) __oob($t39);
$l5 = (ord($__hbM[$t39])) & 255;
$t40 = (($l3 + $l10) & 0xFFFFFFFF); if ($t40 + 1 > $__hbN) __oob($t40);
$l10 = ord($__hbM[$t40]);
$t41 = ($l5 > $l10);
if ($t41) { break 2; }
do {
$t42 = ($l5 === $l10);
if ($t42) { break 1; }
$l11 = 1;
$l7 = 0;
$l12 = $l6;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$l10 = (int)(($l5 === $l11));
$l7 = ($l10) ? 0 : $l5;
$l6 = ((($l10) ? $l5 : 0) + $l6) & 0xFFFFFFFF;
break 3;
} while (false);
f2967($l10, $l4, 1146620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ((($l6 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l11 = ($l6 - $l12) & 0xFFFFFFFF;
$l7 = 0;
} while (false);
$l5 = ($l6 + $l7) & 0xFFFFFFFF;
$t43 = ($l5 < $l4);
if ($t43) { continue 1; }
break;
}
do {
do {
do {
do {
do {
$l7 = (int)(($l9 > $l12));
$l13 = ($l7) ? $l9 : $l12;
$t44 = ($l4 < $l13);
if ($t44) { break 1; }
do {
do {
do {
do {
do {
do {
$l6 = ($l7) ? $l8 : $l11;
$l7 = ($l6 + $l13) & 0xFFFFFFFF;
$t45 = ($l7 < $l6);
if ($t45) { break 1; }
$t46 = ($l7 > $l4);
if ($t46) { break 1; }
$t47 = f3023($l3, ($l3 + $l6) & 0xFFFFFFFF, $l13);
$t48 = ($t47 === 0);
if ($t48) { break 5; }
$l6 = $l4 & 3;
$t49 = ((($l4 + 4294967295) & 0xFFFFFFFF) >= 3);
if ($t49) { break 2; }
$l16 = 0;
$l5 = 0;
break 3;
} while (false);
f2958($l6, $l7, $l4, 1146668);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l4 & 4294967292;
$l16 = 0;
$l5 = 0;
while (true) {
$l7 = ($l3 + $l5) & 0xFFFFFFFF;
$t50 = (($l7 + 3) & 0xFFFFFFFF); if ($t50 + 1 > $__hbN) __oob($t50);
$t51 = (($l7 + 2) & 0xFFFFFFFF); if ($t51 + 1 > $__hbN) __oob($t51);
$t52 = (($l7 + 1) & 0xFFFFFFFF); if ($t52 + 1 > $__hbN) __oob($t52);
$t53 = $l7; if ($t53 + 1 > $__hbN) __oob($t53);
$l16 = (1 << ((ord($__hbM[$t50])) & 63)) | ((1 << ((ord($__hbM[$t51])) & 63)) | ((1 << ((ord($__hbM[$t52])) & 63)) | ((1 << ((ord($__hbM[$t53])) & 63)) | $l16)));
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t54 = ($l10 !== $l5);
if ($t54) { continue 1; }
break;
}
$t55 = ($l6 === 0);
if ($t55) { break 2; }
} while (false);
$l7 = ($l3 + $l5) & 0xFFFFFFFF;
while (true) {
$t56 = $l7; if ($t56 + 1 > $__hbN) __oob($t56);
$l16 = (1 << ((ord($__hbM[$t56])) & 63)) | $l16;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t57 = $l6;
if ($t57) { continue 1; }
break;
}
} while (false);
$l7 = ($l4 - $l13) & 0xFFFFFFFF;
$l6 = (((($l13 > $l7)) ? $l13 : $l7) + 1) & 0xFFFFFFFF;
$l7 = 4294967295;
$l12 = $l13;
$l5 = 4294967295;
break 2;
} while (false);
$l12 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l9 = 1;
$l7 = 0;
$l10 = 1;
$l11 = 0;
do {
while (true) {
$l5 = $l10;
$l14 = ($l5 + $l7) & 0xFFFFFFFF;
$t58 = ($l14 >= $l4);
if ($t58) { break 2; }
$l10 = ((($l4 - $l7) & 0xFFFFFFFF) + ($l5 ^ 4294967295)) & 0xFFFFFFFF;
$t59 = ($l10 >= $l4);
if ($t59) { break 8; }
$l8 = ($l12 - (($l7 + $l11) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t60 = ($l8 >= $l4);
if ($t60) { break 7; }
do {
do {
do {
$t61 = (($l3 + $l10) & 0xFFFFFFFF); if ($t61 + 1 > $__hbN) __oob($t61);
$l10 = (ord($__hbM[$t61])) & 255;
$t62 = (($l3 + $l8) & 0xFFFFFFFF); if ($t62 + 1 > $__hbN) __oob($t62);
$l8 = ord($__hbM[$t62]);
$t63 = ($l10 < $l8);
if ($t63) { break 1; }
$t64 = ($l10 === $l8);
if ($t64) { break 2; }
$l10 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = 0;
$l9 = 1;
$l11 = $l5;
break 3;
} while (false);
$l10 = ($l14 + 1) & 0xFFFFFFFF;
$l9 = ($l10 - $l11) & 0xFFFFFFFF;
$l7 = 0;
break 2;
} while (false);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$l8 = (int)(($l10 === $l9));
$l7 = ($l8) ? 0 : $l10;
$l10 = ((($l8) ? $l10 : 0) + $l5) & 0xFFFFFFFF;
} while (false);
$t65 = ($l9 !== $l6);
if ($t65) { continue 1; }
break;
}
} while (false);
$l9 = 1;
$l7 = 0;
$l10 = 1;
$l14 = 0;
do {
while (true) {
$l5 = $l10;
$l15 = ($l5 + $l7) & 0xFFFFFFFF;
$t66 = ($l15 >= $l4);
if ($t66) { break 2; }
$l10 = ((($l4 - $l7) & 0xFFFFFFFF) + ($l5 ^ 4294967295)) & 0xFFFFFFFF;
$t67 = ($l10 >= $l4);
if ($t67) { break 5; }
$l8 = ($l12 - (($l7 + $l14) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t68 = ($l8 >= $l4);
if ($t68) { break 6; }
do {
do {
do {
$t69 = (($l3 + $l10) & 0xFFFFFFFF); if ($t69 + 1 > $__hbN) __oob($t69);
$l10 = (ord($__hbM[$t69])) & 255;
$t70 = (($l3 + $l8) & 0xFFFFFFFF); if ($t70 + 1 > $__hbN) __oob($t70);
$l8 = ord($__hbM[$t70]);
$t71 = ($l10 > $l8);
if ($t71) { break 1; }
$t72 = ($l10 === $l8);
if ($t72) { break 2; }
$l10 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = 0;
$l9 = 1;
$l14 = $l5;
break 3;
} while (false);
$l10 = ($l15 + 1) & 0xFFFFFFFF;
$l9 = ($l10 - $l14) & 0xFFFFFFFF;
$l7 = 0;
break 2;
} while (false);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$l8 = (int)(($l10 === $l9));
$l7 = ($l8) ? 0 : $l10;
$l10 = ((($l8) ? $l10 : 0) + $l5) & 0xFFFFFFFF;
} while (false);
$t73 = ($l9 !== $l6);
if ($t73) { continue 1; }
break;
}
} while (false);
$l12 = ($l4 - ((($l11 > $l14)) ? $l11 : $l14)) & 0xFFFFFFFF;
do {
do {
$t74 = $l6;
if ($t74) { break 1; }
$l16 = 0;
$l6 = 0;
break 2;
} while (false);
$l5 = $l6 & 3;
do {
do {
$t75 = ($l6 >= 4);
if ($t75) { break 1; }
$l16 = 0;
$l10 = 0;
break 2;
} while (false);
$l9 = $l6 & 4294967292;
$l16 = 0;
$l10 = 0;
while (true) {
$l7 = ($l3 + $l10) & 0xFFFFFFFF;
$t76 = (($l7 + 3) & 0xFFFFFFFF); if ($t76 + 1 > $__hbN) __oob($t76);
$t77 = (($l7 + 2) & 0xFFFFFFFF); if ($t77 + 1 > $__hbN) __oob($t77);
$t78 = (($l7 + 1) & 0xFFFFFFFF); if ($t78 + 1 > $__hbN) __oob($t78);
$t79 = $l7; if ($t79 + 1 > $__hbN) __oob($t79);
$l16 = (1 << ((ord($__hbM[$t76])) & 63)) | ((1 << ((ord($__hbM[$t77])) & 63)) | ((1 << ((ord($__hbM[$t78])) & 63)) | ((1 << ((ord($__hbM[$t79])) & 63)) | $l16)));
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$t80 = ($l9 !== $l10);
if ($t80) { continue 1; }
break;
}
$t81 = ($l5 === 0);
if ($t81) { break 2; }
} while (false);
$l7 = ($l3 + $l10) & 0xFFFFFFFF;
while (true) {
$t82 = $l7; if ($t82 + 1 > $__hbN) __oob($t82);
$l16 = (1 << ((ord($__hbM[$t82])) & 63)) | $l16;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t83 = $l5;
if ($t83) { continue 1; }
break;
}
} while (false);
$l7 = 0;
$l5 = $l4;
} while (false);
$t84 = $l0 + 60; $t85 = $l4; if ($t84 + 4 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255); $__hbM[$t84 + 1] = chr(($t85 >> 8) & 255); $__hbM[$t84 + 2] = chr(($t85 >> 16) & 255); $__hbM[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 56; $t87 = $l3; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 52; $t89 = $l2; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 48; $t91 = $l1; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 40; $t93 = $l5; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 36; $t95 = $l7; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 32; $t97 = $l2; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 28; $t99 = 0; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0 + 24; $t101 = $l6; if ($t100 + 4 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255); $__hbM[$t100 + 1] = chr(($t101 >> 8) & 255); $__hbM[$t100 + 2] = chr(($t101 >> 16) & 255); $__hbM[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0 + 20; $t103 = $l12; if ($t102 + 4 > $__hbN) __oob($t102);
$__hbM[$t102] = chr($t103 & 255); $__hbM[$t102 + 1] = chr(($t103 >> 8) & 255); $__hbM[$t102 + 2] = chr(($t103 >> 16) & 255); $__hbM[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l0 + 16; $t105 = $l13; if ($t104 + 4 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255); $__hbM[$t104 + 1] = chr(($t105 >> 8) & 255); $__hbM[$t104 + 2] = chr(($t105 >> 16) & 255); $__hbM[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0 + 8; $t107 = $l16; if ($t106 + 8 > $__hbN) __oob($t106);
__st64($__hbM, $t106, $t107);
$t108 = $l0; $t109 = 2; if ($t108 + 4 > $__hbN) __oob($t108);
$__hbM[$t108] = chr($t109 & 255); $__hbM[$t108 + 1] = chr(($t109 >> 8) & 255); $__hbM[$t108 + 2] = chr(($t109 >> 16) & 255); $__hbM[$t108 + 3] = chr(($t109 >> 24) & 255);
return;
} while (false);
f2958(0, $l13, $l4, 1146684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l10, $l4, 1146636);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l8, $l4, 1146652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l8, $l4, 1146652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l10, $l4, 1146636);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2983($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 10;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$l5 = $l4;
do {
$t1 = ($l4 < 1000);
if ($t1) { break 1; }
$l3 = 10;
$l5 = $l4;
while (true) {
$l6 = ((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l0 = $l5;
$l5 = __divu($l0, 10000);
$l7 = ($l0 - (__mul32($l5, 10000))) & 0xFFFFFFFF;
$l8 = __divu(($l7 & 65535), 100);
$t2 = (($l8 << (1 & 31)) & 0xFFFFFFFF) + 1146770; if ($t2 + 2 > $__hbN) __oob($t2);
$t3 = (($l6 + 4294967292) & 0xFFFFFFFF); $t4 = (ord($__hbM[$t2]) | (ord($__hbM[$t2 + 1]) << 8)); if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = ((((($l7 - (__mul32($l8, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1146770; if ($t5 + 2 > $__hbN) __oob($t5);
$t6 = (($l6 + 4294967294) & 0xFFFFFFFF); $t7 = (ord($__hbM[$t5]) | (ord($__hbM[$t5 + 1]) << 8)); if ($t6 + 2 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t8 = ($l0 > 9999999);
if ($t8) { continue 1; }
break;
}
} while (false);
do {
do {
$t9 = ($l5 > 9);
if ($t9) { break 1; }
$l0 = $l5;
break 2;
} while (false);
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l0 = __divu(($l5 & 65535), 100);
$t10 = ((((($l5 - (__mul32($l0, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1146770; if ($t10 + 2 > $__hbN) __oob($t10);
$t11 = (((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t12 = (ord($__hbM[$t10]) | (ord($__hbM[$t10 + 1]) << 8)); if ($t11 + 2 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255);
} while (false);
do {
do {
$t13 = ($l4 === 0);
if ($t13) { break 1; }
$t14 = ($l0 === 0);
if ($t14) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t15 = (($l0 << (1 & 31)) & 0xFFFFFFFF) + 1146771; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = (((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t17 = ord($__hbM[$t15]); if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
} while (false);
$t18 = f2973($l1, 1, 1, 0, ((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (10 - $l3) & 0xFFFFFFFF);
$l3 = $t18;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}

function f2984($l0, $l1, $l2, $l3, $l4) {
f2985($l0, $l1, $l2, $l3, $l4);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2985($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 4; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 8; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
do {
$l6 = (int)(($l2 > $l1));
$t6 = $l6;
if ($t6) { break 1; }
$l7 = (int)(($l3 > $l1));
$t7 = $l7;
if ($t7) { break 2; }
$t8 = ($l2 > $l3);
if ($t8) { break 3; }
$t9 = ($l2 === 0);
if ($t9) { break 5; }
$t10 = ($l2 >= $l1);
if ($t10) { break 5; }
$t11 = (($l0 + $l2) & 0xFFFFFFFF); if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = (__s32((__s8_32(ord($__hbM[$t11])))) > __s32(4294967231));
if ($t12) { break 5; }
do {
$l8 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t13 = (($l0 + $l8) & 0xFFFFFFFF); if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = (__s32((__s8_32(ord($__hbM[$t13])))) > __s32(4294967231));
if ($t14) { break 1; }
$l3 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t15 = (($l0 + $l3) & 0xFFFFFFFF); if ($t15 + 1 > $__hbN) __oob($t15);
$l8 = ((__s32((__s8_32(ord($__hbM[$t15])))) > __s32(4294967231))) ? $l3 : (($l2 + 4294967293) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = (($l1 > $l3)) ? $l1 : $l3;
$l3 = ($l6) ? $l2 : $l1;
while (true) {
do {
do {
$t16 = ($l3 === $l2);
if ($t16) { break 1; }
$t17 = (($l0 + $l2) & 0xFFFFFFFF); if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = (__s32((__s8_32(ord($__hbM[$t17])))) <= __s32(4294967231));
if ($t18) { break 2; }
break 7;
} while (false);
f2967($l3, $l1, 1146700);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = ($l2 < $l1);
if ($t19) { continue 1; }
break;
}
$l2 = $l7;
break 4;
} while (false);
$l9 = 7 << (32 & 63);
$t20 = $l5 + 32; $t21 = $l9 | ((($l5 + 8) & 0xFFFFFFFF)); if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l5 + 24; $t23 = $l9 | $l5; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
f2957(1048791, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 7 << (32 & 63);
$t24 = $l5 + 32; $t25 = $l9 | ((($l5 + 8) & 0xFFFFFFFF)); if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l5 + 24; $t27 = $l9 | ((($l5 + 4) & 0xFFFFFFFF)); if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
f2957(1048852, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 7 << (32 & 63);
$t28 = $l5 + 32; $t29 = $l9 | ((($l5 + 4) & 0xFFFFFFFF)); if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l5 + 24; $t31 = $l9 | $l5; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
f2957(1048654, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l5 + 12; $t33 = $l8; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l5 + 16; $t35 = $l2; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
do {
$t36 = ($l8 > $l2);
if ($t36) { break 1; }
$t37 = ($l2 > $l1);
if ($t37) { break 1; }
do {
$t38 = ($l8 === $l1);
if ($t38) { break 1; }
do {
$t39 = ($l8 === 0);
if ($t39) { break 1; }
$t40 = (($l0 + $l8) & 0xFFFFFFFF); if ($t40 + 1 > $__hbN) __oob($t40);
$t41 = (__s32((__s8_32(ord($__hbM[$t40])))) <= __s32(4294967231));
if ($t41) { break 3; }
} while (false);
$t42 = ($l2 === $l1);
if ($t42) { break 1; }
$t43 = (($l0 + $l2) & 0xFFFFFFFF); if ($t43 + 1 > $__hbN) __oob($t43);
$t44 = (__s32((__s8_32(ord($__hbM[$t43])))) <= __s32(4294967231));
if ($t44) { break 2; }
} while (false);
$t45 = ($l8 === $l2);
if ($t45) { break 3; }
do {
do {
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
$t46 = $l2; if ($t46 + 1 > $__hbN) __oob($t46);
$l3 = __s8_32(ord($__hbM[$t46]));
$t47 = (__s32($l3) <= __s32(4294967295));
if ($t47) { break 1; }
$l3 = $l3 & 255;
break 2;
} while (false);
$t48 = $l2 + 1; if ($t48 + 1 > $__hbN) __oob($t48);
$l1 = (ord($__hbM[$t48])) & 63;
$l0 = $l3 & 31;
do {
$t49 = ($l3 > 4294967263);
if ($t49) { break 1; }
$l3 = (($l0 << (6 & 31)) & 0xFFFFFFFF) | $l1;
break 2;
} while (false);
$t50 = $l2 + 2; if ($t50 + 1 > $__hbN) __oob($t50);
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__hbM[$t50])) & 63);
do {
$t51 = ($l3 >= 4294967280);
if ($t51) { break 1; }
$l3 = $l1 | (($l0 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t52 = $l2 + 3; if ($t52 + 1 > $__hbN) __oob($t52);
$l3 = ((($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__hbM[$t52])) & 63)) | ((($l0 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$t53 = $l5 + 20; $t54 = $l3; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l5 + 40; $t56 = (161 << (32 & 63)) | ((($l5 + 12) & 0xFFFFFFFF)); if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$t57 = $l5 + 32; $t58 = (162 << (32 & 63)) | ((($l5 + 20) & 0xFFFFFFFF)); if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
$t59 = $l5 + 24; $t60 = (7 << (32 & 63)) | $l5; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
f2957(1064024, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2984($l0, $l1, $l8, $l2, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t61 = ($l3 === 0);
if ($t61) { break 3; }
$t62 = ($l3 >= $l1);
if ($t62) { break 3; }
$t63 = (($l0 + $l3) & 0xFFFFFFFF); if ($t63 + 1 > $__hbN) __oob($t63);
$t64 = (__s32((__s8_32(ord($__hbM[$t63])))) > __s32(4294967231));
if ($t64) { break 3; }
do {
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t65 = (($l0 + $l8) & 0xFFFFFFFF); if ($t65 + 1 > $__hbN) __oob($t65);
$t66 = (__s32((__s8_32(ord($__hbM[$t65])))) > __s32(4294967231));
if ($t66) { break 1; }
$l2 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t67 = (($l0 + $l2) & 0xFFFFFFFF); if ($t67 + 1 > $__hbN) __oob($t67);
$l8 = ((__s32((__s8_32(ord($__hbM[$t67])))) > __s32(4294967231))) ? $l2 : (($l3 + 4294967293) & 0xFFFFFFFF);
} while (false);
$l2 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = (($l1 > $l2)) ? $l1 : $l2;
$l2 = ($l7) ? $l3 : $l1;
do {
while (true) {
do {
do {
$t68 = ($l2 === $l3);
if ($t68) { break 1; }
$t69 = (($l0 + $l3) & 0xFFFFFFFF); if ($t69 + 1 > $__hbN) __oob($t69);
$t70 = (__s32((__s8_32(ord($__hbM[$t69])))) <= __s32(4294967231));
if ($t70) { break 2; }
break 4;
} while (false);
f2967($l2, $l1, 1146700);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t71 = ($l3 < $l1);
if ($t71) { continue 1; }
break;
}
$l3 = $l6;
} while (false);
$t72 = $l5 + 12; $t73 = $l8; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5 + 16; $t75 = $l3; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = ($l8 > $l3);
if ($t76) { break 2; }
$t77 = ($l3 > $l1);
if ($t77) { break 2; }
do {
$t78 = ($l8 === $l1);
if ($t78) { break 1; }
do {
$t79 = ($l8 === 0);
if ($t79) { break 1; }
$t80 = (($l0 + $l8) & 0xFFFFFFFF); if ($t80 + 1 > $__hbN) __oob($t80);
$t81 = (__s32((__s8_32(ord($__hbM[$t80])))) <= __s32(4294967231));
if ($t81) { break 4; }
} while (false);
$t82 = ($l3 === $l1);
if ($t82) { break 1; }
$t83 = (($l0 + $l3) & 0xFFFFFFFF); if ($t83 + 1 > $__hbN) __oob($t83);
$t84 = (__s32((__s8_32(ord($__hbM[$t83])))) <= __s32(4294967231));
if ($t84) { break 3; }
} while (false);
$t85 = ($l8 === $l3);
if ($t85) { break 1; }
do {
do {
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
$t86 = $l2; if ($t86 + 1 > $__hbN) __oob($t86);
$l3 = __s8_32(ord($__hbM[$t86]));
$t87 = (__s32($l3) <= __s32(4294967295));
if ($t87) { break 1; }
$l3 = $l3 & 255;
break 2;
} while (false);
$t88 = $l2 + 1; if ($t88 + 1 > $__hbN) __oob($t88);
$l1 = (ord($__hbM[$t88])) & 63;
$l0 = $l3 & 31;
do {
$t89 = ($l3 > 4294967263);
if ($t89) { break 1; }
$l3 = (($l0 << (6 & 31)) & 0xFFFFFFFF) | $l1;
break 2;
} while (false);
$t90 = $l2 + 2; if ($t90 + 1 > $__hbN) __oob($t90);
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__hbM[$t90])) & 63);
do {
$t91 = ($l3 >= 4294967280);
if ($t91) { break 1; }
$l3 = $l1 | (($l0 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t92 = $l2 + 3; if ($t92 + 1 > $__hbN) __oob($t92);
$l3 = ((($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__hbM[$t92])) & 63)) | ((($l0 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$t93 = $l5 + 20; $t94 = $l3; if ($t93 + 4 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255); $__hbM[$t93 + 1] = chr(($t94 >> 8) & 255); $__hbM[$t93 + 2] = chr(($t94 >> 16) & 255); $__hbM[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l5 + 40; $t96 = (161 << (32 & 63)) | ((($l5 + 12) & 0xFFFFFFFF)); if ($t95 + 8 > $__hbN) __oob($t95);
__st64($__hbM, $t95, $t96);
$t97 = $l5 + 32; $t98 = (162 << (32 & 63)) | ((($l5 + 20) & 0xFFFFFFFF)); if ($t97 + 8 > $__hbN) __oob($t97);
__st64($__hbM, $t97, $t98);
$t99 = $l5 + 24; $t100 = (7 << (32 & 63)) | ((($l5 + 4) & 0xFFFFFFFF)); if ($t99 + 8 > $__hbN) __oob($t99);
__st64($__hbM, $t99, $t100);
f2957(1064106, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988($l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2984($l0, $l1, $l8, $l3, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 7 << (32 & 63);
$t101 = $l5 + 32; $t102 = $l9 | ((($l5 + 8) & 0xFFFFFFFF)); if ($t101 + 8 > $__hbN) __oob($t101);
__st64($__hbM, $t101, $t102);
$t103 = $l5 + 24; $t104 = $l9 | ((($l5 + 4) & 0xFFFFFFFF)); if ($t103 + 8 > $__hbN) __oob($t103);
__st64($__hbM, $t103, $t104);
f2957(1048852, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2986($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 & 33554432;
if ($t1) { break 1; }
$t2 = $l3 & 67108864;
if ($t2) { break 2; }
$t3 = f2983($l0, $l1);
$t4 = ($t3 === 0);
if ($t4) { break 3; }
$l4 = 1;
break 4;
} while (false);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$l3 = 0;
while (true) {
$t6 = ($l4 & 15) + 1145672; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t8 = ord($__hbM[$t6]); if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l4 >> (4 & 31);
$t9 = $l4;
if ($t9) { continue 1; }
break;
}
$l4 = 1;
$t10 = f2973($l1, 1, 1163024, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = $l0; if ($t12 + 4 > $__hbN) __oob($t12);
$l4 = unpack('V', $__hbM, $t12)[1];
$l3 = 0;
while (true) {
$t13 = ($l4 & 15) + 1163026; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t15 = ord($__hbM[$t13]); if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l4 >> (4 & 31);
$t16 = $l4;
if ($t16) { continue 1; }
break;
}
$l4 = 1;
$t17 = f2973($l1, 1, 1163024, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$t18 = $t17;
if ($t18) { break 2; }
} while (false);
do {
$t19 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l1 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = (unpack('V', $__hbM, $t20)[1]) + 12; if ($t21 + 4 > $__hbN) __oob($t21);
global $__hbT;
$t22 = ($__hbT[unpack('V', $__hbM, $t21)[1]])(unpack('V', $__hbM, $t19)[1], 1162756, 2);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$l4 = 1;
break 2;
} while (false);
$l3 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
$t24 = $l1 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$l4 = unpack('V', $__hbM, $t24)[1];
$t25 = $l4 & 33554432;
if ($t25) { break 1; }
$t26 = $l4 & 67108864;
if ($t26) { break 2; }
$t27 = f2983($l3, $l1);
$l4 = $t27;
break 3;
} while (false);
$t28 = $l3; if ($t28 + 4 > $__hbN) __oob($t28);
$l4 = unpack('V', $__hbM, $t28)[1];
$l3 = 0;
while (true) {
$t29 = ($l4 & 15) + 1145672; if ($t29 + 1 > $__hbN) __oob($t29);
$t30 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t31 = ord($__hbM[$t29]); if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l4 >> (4 & 31);
$t32 = $l4;
if ($t32) { continue 1; }
break;
}
$t33 = f2973($l1, 1, 1163024, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$l4 = $t33;
break 2;
} while (false);
$t34 = $l3; if ($t34 + 4 > $__hbN) __oob($t34);
$l4 = unpack('V', $__hbM, $t34)[1];
$l3 = 0;
while (true) {
$t35 = ($l4 & 15) + 1163026; if ($t35 + 1 > $__hbN) __oob($t35);
$t36 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t37 = ord($__hbM[$t35]); if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l4 >> (4 & 31);
$t38 = $l4;
if ($t38) { continue 1; }
break;
}
$t39 = f2973($l1, 1, 1163024, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$l4 = $t39;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l4;
}

function f2987($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 1;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = $l5 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
global $__hbT;
$t3 = ($__hbT[$l1])($l4, 39);
$t4 = $t3;
if ($t4) { break 1; }
$l3 = 1;
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
f2962($l2, unpack('V', $__hbM, $t5)[1], 1, 0);
do {
do {
$t6 = $l2 + 13; if ($t6 + 1 > $__hbN) __oob($t6);
$l0 = ord($__hbM[$t6]);
$t7 = ($l0 < 129);
if ($t7) { break 1; }
$t8 = $l2; if ($t8 + 4 > $__hbN) __oob($t8);
global $__hbT;
$t9 = ($__hbT[$l1])($l4, unpack('V', $__hbM, $t8)[1]);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = $l2 + 12; if ($t11 + 1 > $__hbN) __oob($t11);
$l6 = ord($__hbM[$t11]);
$t12 = $l5 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
global $__hbT;
$t13 = ($__hbT[unpack('V', $__hbM, $t12)[1]])($l4, ($l2 + $l6) & 0xFFFFFFFF, ($l0 - $l6) & 0xFFFFFFFF);
$t14 = $t13;
if ($t14) { break 2; }
} while (false);
global $__hbT;
$t15 = ($__hbT[$l1])($l4, 39);
$l3 = $t15;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}

function f2988($l0) {
f2953(1146716, 43, $l0);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2989($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 4; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 8; $t5 = (160 << (32 & 63)) | $l3; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
f2957(1049605, ($l3 + 8) & 0xFFFFFFFF, $l2);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2990($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 4; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 12; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l5 + 8; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 24; $t9 = (158 << (32 & 63)) | ((($l5 + 8) & 0xFFFFFFFF)); if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l5 + 16; $t11 = (160 << (32 & 63)) | $l5; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
f2957(1049601, ($l5 + 16) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2991($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]) + 12; if ($t2 + 4 > $__hbN) __oob($t2);
global $__hbT;
$t3 = ($__hbT[unpack('V', $__hbM, $t2)[1]])(unpack('V', $__hbM, $t0)[1], $l1);
return $t3;
}

function f2992($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f2956(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
return $t4;
}

function f2993($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$l0 = 0;
while (true) {
$t1 = ($l3 & 15) + 1145672; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = (((((($l2 + 8) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t3 = ord($__hbM[$t1]); if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = $l3 >> (4 & 31);
$t4 = $l3;
if ($t4) { continue 1; }
break;
}
$t5 = f2973($l1, 1, 1163024, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2994($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
do {
$l4 = (($l2 + 3) & 0xFFFFFFFF) & 4294967292;
$t0 = ($l4 !== $l2);
if ($t0) { break 1; }
$l5 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l4 = 0;
break 2;
} while (false);
$l4 = ($l4 - $l2) & 0xFFFFFFFF;
$l4 = (($l4 < $l3)) ? $l4 : $l3;
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l6 = 0;
$l7 = $l1 & 255;
$l8 = 1;
while (true) {
$t2 = (($l2 + $l6) & 0xFFFFFFFF); if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) === $l7);
if ($t3) { break 5; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t4 = ($l4 !== $l6);
if ($t4) { continue 1; }
break;
}
} while (false);
$l5 = ($l3 + 4294967288) & 0xFFFFFFFF;
$t5 = ($l4 > $l5);
if ($t5) { break 2; }
} while (false);
$l6 = __mul32(($l1 & 255), 16843009);
while (true) {
$l7 = ($l2 + $l4) & 0xFFFFFFFF;
$t6 = $l7; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = (unpack('V', $__hbM, $t6)[1]) ^ $l6;
$t7 = (($l7 + 4) & 0xFFFFFFFF); if ($t7 + 4 > $__hbN) __oob($t7);
$l7 = (unpack('V', $__hbM, $t7)[1]) ^ $l6;
$t8 = ((((((16843008 - $l8) & 0xFFFFFFFF) | $l8) & (((16843008 - $l7) & 0xFFFFFFFF) | $l7)) & 2155905152) !== 2155905152);
if ($t8) { break 2; }
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t9 = ($l4 <= $l5);
if ($t9) { continue 1; }
break;
}
} while (false);
do {
$t10 = ($l3 === $l4);
if ($t10) { break 1; }
$l6 = $l1 & 255;
$l8 = 1;
while (true) {
do {
$t11 = (($l2 + $l4) & 0xFFFFFFFF); if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) !== $l6);
if ($t12) { break 1; }
$l6 = $l4;
break 4;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t13 = ($l3 !== $l4);
if ($t13) { continue 1; }
break;
}
} while (false);
$l8 = 0;
} while (false);
$t14 = $l0 + 4; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l8; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
}

function f2995($l0) {
f2957(1147226, 51, $l0);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2996($l0) {
f2957(1147251, 115, $l0);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2997($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = ($l1 < 131072);
if ($t0) { break 1; }
$t1 = $l0; $t2 = 4294967295; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
return;
} while (false);
$l3 = ($l2 + (__mul32(($l1 >> (16 & 31)), 24))) & 0xFFFFFFFF;
$t3 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$l2 = 0;
do {
do {
do {
$t4 = $l3 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l5;
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 2; } else { break 1; }
} while (false);
$l2 = 0;
$l6 = $l1 & 65535;
while (true) {
$l7 = $l5 >> (1 & 31);
$l8 = ($l7 + $l2) & 0xFFFFFFFF;
$t6 = (($l4 + (__mul32($l8, 6))) & 0xFFFFFFFF); if ($t6 + 2 > $__hbN) __oob($t6);
$l2 = ((((ord($__hbM[$t6]) | (ord($__hbM[$t6 + 1]) << 8))) > $l6)) ? $l2 : $l8;
$l5 = ($l5 - $l7) & 0xFFFFFFFF;
$t7 = ($l5 > 1);
if ($t7) { continue 1; }
break;
}
} while (false);
$l2 = ($l4 + (__mul32($l2, 6))) & 0xFFFFFFFF;
$t8 = $l2; if ($t8 + 2 > $__hbN) __oob($t8);
$l5 = (ord($__hbM[$t8]) | (ord($__hbM[$t8 + 1]) << 8));
$l7 = $l1 & 65535;
$t9 = ($l5 > $l7);
if ($t9) { break 1; }
$t10 = (($l2 + 2) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = (((($l5 + (ord($__hbM[$t10]))) & 0xFFFFFFFF) & 65535) < $l7);
if ($t11) { break 1; }
$t12 = $l2 + 3; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = (($l5 ^ $l1) & (ord($__hbM[$t12]))) & 1;
if ($t13) { break 1; }
$t14 = $l0 + 4; $t15 = 0; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 4; if ($t16 + 2 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = ($l1 & 65536) | (((((ord($__hbM[$t16]) | (ord($__hbM[$t16 + 1]) << 8))) + $l1) & 0xFFFFFFFF) & 65535); if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
$t19 = $l3 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l4 = unpack('V', $__hbM, $t19)[1];
$l2 = 0;
do {
do {
do {
do {
do {
do {
$t20 = $l3 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
$l5 = unpack('V', $__hbM, $t20)[1];
$t21 = $l5;
if ($t21 === 0) { break 3; } elseif ($t21 === 1) { break 2; } else { break 1; }
} while (false);
$l2 = 0;
$l6 = $l1 & 65535;
while (true) {
$l7 = $l5 >> (1 & 31);
$l8 = ($l7 + $l2) & 0xFFFFFFFF;
$t22 = (($l4 + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t22 + 2 > $__hbN) __oob($t22);
$l2 = ((((ord($__hbM[$t22]) | (ord($__hbM[$t22 + 1]) << 8))) > $l6)) ? $l2 : $l8;
$l5 = ($l5 - $l7) & 0xFFFFFFFF;
$t23 = ($l5 > 1);
if ($t23) { continue 1; }
break;
}
} while (false);
$l2 = ($l4 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = $l2; if ($t24 + 2 > $__hbN) __oob($t24);
$t25 = (((ord($__hbM[$t24]) | (ord($__hbM[$t24 + 1]) << 8))) === ($l1 & 65535));
if ($t25) { break 2; }
} while (false);
$t26 = $l3 + 20; if ($t26 + 4 > $__hbN) __oob($t26);
$l2 = unpack('V', $__hbM, $t26)[1];
$t27 = ($l2 === 0);
if ($t27) { break 3; }
$l5 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t28 = $l3 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$l2 = unpack('V', $__hbM, $t28)[1];
$l7 = $l1 & 65535;
break 2;
} while (false);
$l5 = $l1 & 65536;
$t29 = $l2 + 6; if ($t29 + 2 > $__hbN) __oob($t29);
$t30 = $l0 + 8; $t31 = $l5 | ((ord($__hbM[$t29]) | (ord($__hbM[$t29 + 1]) << 8))); if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 4; if ($t32 + 2 > $__hbN) __oob($t32);
$t33 = $l0 + 4; $t34 = $l5 | ((ord($__hbM[$t32]) | (ord($__hbM[$t32 + 1]) << 8))); if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 2; if ($t35 + 2 > $__hbN) __oob($t35);
$t36 = $l0; $t37 = $l5 | ((ord($__hbM[$t35]) | (ord($__hbM[$t35 + 1]) << 8))); if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
return;
} while (false);
do {
while (true) {
$t38 = $l2; if ($t38 + 2 > $__hbN) __oob($t38);
$t39 = (((ord($__hbM[$t38]) | (ord($__hbM[$t38 + 1]) << 8))) === $l7);
if ($t39) { break 2; }
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t40 = ($l5 === 0);
if ($t40) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = (($l2 + 12) & 0xFFFFFFFF); if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = $l0 + 8; $t43 = unpack('V', $__hbM, $t41)[1]; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = (($l2 + 4) & 0xFFFFFFFF); if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l0; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
return;
} while (false);
$t47 = $l0; $t48 = 4294967295; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
}

function f2998($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = ($l1 < 192);
if ($t0) { break 1; }
do {
$t1 = ($l1 < 256);
if ($t1) { break 1; }
f2997(($l2 + 4) & 0xFFFFFFFF, $l1, 1148488);
$t2 = $l0 + 4; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) === 4294967295);
if ($t7) { break 3; }
$t8 = $l2 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 4; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
break 3;
} while (false);
do {
do {
$t14 = ($l1 > 222);
if ($t14) { break 1; }
$t15 = ($l1 !== 215);
if ($t15) { break 2; }
} while (false);
$t16 = $l0 + 4; $t17 = 0; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l0; $t19 = $l1; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
break 3;
} while (false);
$t20 = $l0 + 4; $t21 = 0; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l0; $t23 = ($l1 + 32) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
$t24 = $l0 + 4; $t25 = 0; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l0; $t27 = (((($l1 + 4294967231) & 0xFFFFFFFF) < 26)) ? ($l1 | 32) : $l1; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2999($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 73459)) ? 0 : 18;
$t0 = $l2;
$l2 = $l2 | 9;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148776; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__hbM, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = $l2 | 4;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148776; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__hbM, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148776; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__hbM, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148776; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = (($l0 < ((unpack('V', $__hbM, $t7)[1]) & 2097151))) ? $t6 : $l2;
$t8 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t9 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148776; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = (($l0 < ((unpack('V', $__hbM, $t9)[1]) & 2097151))) ? $t8 : $l2;
$t10 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148776; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = ((unpack('V', $__hbM, $t10)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1148776) & 0xFFFFFFFF;
$t11 = $l2 + 1148776; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = (unpack('V', $__hbM, $t11)[1]) >> (21 & 31);
$l4 = 927;
do {
do {
$t12 = ($l3 > 34);
if ($t12) { break 1; }
$t13 = $l5 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = (unpack('V', $__hbM, $t13)[1]) >> (21 & 31);
$t14 = ($l3 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = (unpack('V', $__hbM, $t15)[1]) & 2097151;
} while (false);
do {
$t16 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t16) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
$t17 = (($l2 + 1143486) & 0xFFFFFFFF); if ($t17 + 1 > $__hbN) __oob($t17);
$l0 = ($l0 + (ord($__hbM[$t17]))) & 0xFFFFFFFF;
$t18 = ($l0 > $l3);
if ($t18) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = ($l4 !== $l2);
if ($t19) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
}

function f3000($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = (int)(($l0 > 8071));
$t0 = $l1;
$l1 = ($l1) ? 2 : 1;
$t1 = (($l1 << (2 & 31)) & 0xFFFFFFFF) + 1149144; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = (($l0 < ((unpack('V', $__hbM, $t1)[1]) & 2097151))) ? $t0 : $l1;
$t2 = (($l1 << (2 & 31)) & 0xFFFFFFFF) + 1149144; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1;
$l1 = ((unpack('V', $__hbM, $t2)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l2 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l2 = ((($t3 + ((int)(($l1 < $l2)))) & 0xFFFFFFFF) + ((int)(($l1 === $l2)))) & 0xFFFFFFFF;
$l1 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l3 = ($l1 + 1149144) & 0xFFFFFFFF;
$l4 = 21;
$t4 = $l1 + 1149144; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = (unpack('V', $__hbM, $t4)[1]) >> (21 & 31);
do {
do {
$t5 = ($l2 > 1);
if ($t5) { break 1; }
$t6 = $l3 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = (unpack('V', $__hbM, $t6)[1]) >> (21 & 31);
$t7 = $l2;
if ($t7) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t8 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = (unpack('V', $__hbM, $t8)[1]) & 2097151;
} while (false);
do {
$t9 = ((($l4 + ($l1 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t9) { break 1; }
$l2 = ($l0 - $l2) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
$t10 = (($l1 + 1145270) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$l0 = ($l0 + (ord($__hbM[$t10]))) & 0xFFFFFFFF;
$t11 = ($l0 > $l2);
if ($t11) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t12 = ($l4 !== $l1);
if ($t12) { continue 1; }
break;
}
} while (false);
return $l1 & 1;
}

function f3001($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 0;
do {
$t0 = ((($l0 + 4294967126) & 0xFFFFFFFF) > 125781);
if ($t0) { break 1; }
do {
do {
do {
$t1 = ($l0 >> (10 & 31)) + 1145291; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((((ord($__hbM[$t1])) << (4 & 31)) & 0xFFFFFFFF) | (($l0 >> (6 & 31)) & 15)) + 1149696; if ($t2 + 1 > $__hbN) __oob($t2);
$l1 = ord($__hbM[$t2]);
$t3 = ($l1 < 62);
if ($t3) { break 1; }
$l2 = ($l1 + 4294967234) & 0xFFFFFFFF;
$t4 = ($l1 >= 83);
if ($t4) { break 2; }
$l1 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t5 = $l1 + 1149156; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (((ord($__hbM[$t5])) << (3 & 31)) & 0xFFFFFFFF) + 1149200; if ($t6 + 8 > $__hbN) __oob($t6);
$l2 = (1 << ($l2 & 31)) & 0xFFFFFFFF;
$l3 = (unpack('P', $__hbM, $t6)[1]) ^ (($l2 & 1046526) ? 0 : -1);
$t7 = $l1 + 1149157; if ($t7 + 1 > $__hbN) __oob($t7);
$l4 = (ord($__hbM[$t7]));
do {
$t8 = (($l2 & 1247233) === 0);
if ($t8) { break 1; }
$l3 = __rotl64($l3, ($l4 & 255));
break 4;
} while (false);
$l3 = __shru64($l3, $l4);
break 3;
} while (false);
$t9 = (($l1 << (3 & 31)) & 0xFFFFFFFF) + 1149200; if ($t9 + 8 > $__hbN) __oob($t9);
$l3 = unpack('P', $__hbM, $t9)[1];
break 2;
} while (false);
f2967($l2, 21, 1145688);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ((__shru64($l3, $l0)) & 0xFFFFFFFF);
} while (false);
return $l1 & 1;
}

function f3002($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 0;
do {
$t0 = ((($l0 + 4294967104) & 0xFFFFFFFF) > 127807);
if ($t0) { break 1; }
do {
do {
do {
$t1 = ($l0 >> (10 & 31)) + 1145414; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((((ord($__hbM[$t1])) << (4 & 31)) & 0xFFFFFFFF) | (($l0 >> (6 & 31)) & 15)) + 1150440; if ($t2 + 1 > $__hbN) __oob($t2);
$l1 = ord($__hbM[$t2]);
$t3 = ($l1 < 46);
if ($t3) { break 1; }
$l2 = ($l1 + 4294967250) & 0xFFFFFFFF;
$t4 = ($l1 >= 71);
if ($t4) { break 2; }
$l1 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t5 = $l1 + 1150016; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (((ord($__hbM[$t5])) << (3 & 31)) & 0xFFFFFFFF) + 1150072; if ($t6 + 8 > $__hbN) __oob($t6);
$l2 = (1 << ($l2 & 31)) & 0xFFFFFFFF;
$l3 = (unpack('P', $__hbM, $t6)[1]) ^ (($l2 & 33539069) ? 0 : -1);
$t7 = $l1 + 1150017; if ($t7 + 1 > $__hbN) __oob($t7);
$l4 = (ord($__hbM[$t7]));
do {
$t8 = (($l2 & 4258818) === 0);
if ($t8) { break 1; }
$l3 = __rotl64($l3, ($l4 & 255));
break 4;
} while (false);
$l3 = __shru64($l3, $l4);
break 3;
} while (false);
$t9 = (($l1 << (3 & 31)) & 0xFFFFFFFF) + 1150072; if ($t9 + 8 > $__hbN) __oob($t9);
$l3 = unpack('P', $__hbM, $t9)[1];
break 2;
} while (false);
f2967($l2, 25, 1145688);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ((__shru64($l3, $l0)) & 0xFFFFFFFF);
} while (false);
return $l1 & 1;
}

