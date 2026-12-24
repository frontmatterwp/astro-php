<?php
namespace AstroValidation;
function f1272($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = f514($l0);
do {
do {
do {
$t1 = $l0 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ($l2 === (unpack('V', $__hbM, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = f1259($l1, ord($__hbM[$t4]));
$t6 = $t5;
if ($t6) { break 2; }
} while (false);
f760($l0);
$t7 = $l0 + 52; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 56; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f514($l0);
$l3 = ($l0 + 76) & 0xFFFFFFFF;
do {
while (true) {
$t11 = $l0 + 56; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = $l0 + 52; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l2 === (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 2; }
do {
do {
do {
$t14 = $l2; if ($t14 + 1 > $__hbN) __oob($t14);
$l2 = ord($__hbM[$t14]);
$t15 = ($l2 !== 95);
if ($t15) { break 1; }
$t16 = f514($l0);
$t17 = $l3; $t18 = 1; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
do {
$t19 = $l0 + 56; if ($t19 + 4 > $__hbN) __oob($t19);
$l2 = unpack('V', $__hbM, $t19)[1];
$t20 = $l0 + 52; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ($l2 === (unpack('V', $__hbM, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l2; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = f1259($l1, ord($__hbM[$t22]));
$t24 = $t23;
if ($t24) { break 3; }
} while (false);
f760($l0);
$t25 = $l0 + 52; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l0 + 56; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
break 6;
} while (false);
$t28 = f1259($l1, $l2);
$t29 = ($t28 === 0);
if ($t29) { break 2; }
} while (false);
$t30 = f514($l0);
continue 2;
} while (false);
break;
}
$t31 = $l0 + 56; if ($t31 + 4 > $__hbN) __oob($t31);
$l2 = unpack('V', $__hbM, $t31)[1];
$t32 = $l0 + 52; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = ($l2 === (unpack('V', $__hbM, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l2; if ($t34 + 1 > $__hbN) __oob($t34);
$t35 = ((ord($__hbM[$t34])) !== 110);
if ($t35) { break 1; }
$t36 = $l0 + 56; $t37 = ($l2 + 1) & 0xFFFFFFFF; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$l1 = ($l1 + 6) & 0xFFFFFFFF;
} while (false);
$t38 = f1273($l0, $l1);
$s0 = $t38;
return $s0;
} while (false);
return 0;
}

function f1273($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
do {
do {
do {
$t3 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$l3 = __s8_32(ord($__hbM[$t3]));
$t4 = (__s32($l3) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = f529(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t5;
$t6 = ($l3 === 4294967295);
if ($t6) { break 3; }
$t7 = f1281($l3);
$t8 = $t7;
if ($t8) { break 2; }
break 4;
} while (false);
$t9 = f1282($l3);
$t10 = ($t9 === 0);
if ($t10) { break 3; }
} while (false);
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$t11 = $l0 + 48; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = ($l2 - (unpack('V', $__hbM, $t11)[1])) & 0xFFFFFFFF;
do {
while (true) {
$t12 = f514($l0);
$t13 = f529($l3);
$l1 = $t13;
$t14 = ($l1 === 4294967295);
if ($t14) { break 2; }
$t15 = f1281($l1);
$t16 = $t15;
if ($t16) { continue 1; }
break;
}
} while (false);
$t17 = $l0 + 56; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l0 + 48; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f1283($l2, ((unpack('V', $__hbM, $t17)[1]) - (unpack('V', $__hbM, $t18)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t19);
$t20 = $l0 + 52; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l0 + 56; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
f2988(1070668);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
}

function f1274($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = 255;
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = (((ord($__hbM[$t3])) | 32) !== 101);
if ($t4) { break 1; }
$t5 = f514($l0);
$t6 = f1275($l0);
$l1 = $t6;
} while (false);
return $l1;
}

function f1275($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 154;
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$l3 = 155;
do {
do {
$t3 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) + 4294967253) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 2; } else { break 3; }
} while (false);
$l3 = 154;
} while (false);
$t5 = f514($l0);
$l1 = $l3;
} while (false);
f1278($l0);
return $l1;
}

function f1276($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 152;
$l2 = 152;
do {
while (true) {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 2; }
do {
do {
do {
$t3 = $l3; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
$t4 = (($l4 & 248) !== 48);
if ($t4) { break 1; }
$l3 = $l1;
$l5 = $l2;
break 2;
} while (false);
$l3 = 149;
$l5 = 149;
$t5 = (($l4 & 254) !== 56);
if ($t5) { break 2; }
} while (false);
$t6 = f514($l0);
$l1 = $l3;
$l2 = $l5;
continue 2;
} while (false);
break;
}
do {
do {
$t7 = ($l4 === 46);
if ($t7) { break 1; }
$t8 = ($l4 === 101);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = (($l1 & 255) !== 149);
if ($t9) { break 2; }
$t10 = f514($l0);
$t11 = f1277($l0);
$s0 = $t11;
return $s0;
} while (false);
$t12 = (($l1 & 255) !== 149);
if ($t12) { break 1; }
$t13 = f514($l0);
$t14 = f1275($l0);
$s0 = $t14;
return $s0;
} while (false);
$t15 = f1273($l0, $l2);
return $t15;
}

function f1277($l0) {
f1280($l0);
$t0 = f1274($l0);
$t1 = f1273($l0, 150);
return $t1;
}

function f1278($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = (((((ord($__hbM[$t3])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t4) { break 2; }
} while (false);
f760($l0);
return;
} while (false);
$t5 = f514($l0);
f1279($l0);
}

function f1279($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = ($l0 + 76) & 0xFFFFFFFF;
do {
while (true) {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 2; }
do {
do {
$t3 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$l2 = ord($__hbM[$t3]);
$t4 = ($l2 !== 95);
if ($t4) { break 1; }
$t5 = f514($l0);
$t6 = $l1; $t7 = 1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
do {
$t8 = $l0 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = $l0 + 52; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l2 === (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l2; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = (((((ord($__hbM[$t11])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t12) { break 3; }
} while (false);
f760($l0);
break 4;
} while (false);
$t13 = (((($l2 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t13) { break 3; }
} while (false);
$t14 = f514($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f1280($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = (((((ord($__hbM[$t3])) + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t4) { break 1; }
$t5 = f514($l0);
f1279($l0);
} while (false);
}

function f1281($l0) {
global $__hbM, $__hbN;
do {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = f1247($l0);
$l0 = $t1;
break 2;
} while (false);
$t2 = $l0 + 1118336; if ($t2 + 1 > $__hbN) __oob($t2);
$l0 = ord($__hbM[$t2]);
} while (false);
return $l0 & 1;
}

function f1282($l0) {
global $__hbM, $__hbN;
do {
$t0 = ($l0 > 127);
if ($t0) { break 1; }
$t1 = $l0 + 1118336; if ($t1 + 1 > $__hbN) __oob($t1);
$s0 = ((ord($__hbM[$t1])) & 2) >> (1 & 31);
return $s0;
} while (false);
f2967($l0, 128, 1072004);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1283($l0, $l1) {
$t0 = f447(1073929, 31);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1284($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1285(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 4294967295;
do {
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (((unpack('V', $__hbM, $t0)[1]) & 1) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
do {
while (true) {
f1285($l2, $l1);
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) !== 1);
if ($t4) { break 2; }
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = (unpack('V', $__hbM, $t5)[1]) | (($l4 << (4 & 31)) & 0xFFFFFFFF);
$t6 = ($l4 > 1114111);
if ($t6) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ((((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l4;
$t7 = $l1;
$l1 = (int)(($l1 === 4294967295));
$l4 = ($l1) ? $l4 : $t7;
$l3 = ($l1) ? 2 : 0;
break 2;
} while (false);
} while (false);
$t8 = $l0 + 4; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1285($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
do {
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
break 2;
} while (false);
do {
$t3 = $l3; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
$l5 = ($l4 + 4294967248) & 0xFFFFFFFF;
$t4 = (($l5 & 255) < 10);
if ($t4) { break 1; }
$l4 = $l4 | 32;
$t5 = (((($l4 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t5) { break 2; }
$l5 = ($l4 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l2 = 1;
$t6 = $l1 + 56; $t7 = ($l3 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = $l5 & 255;
} while (false);
$t8 = $l0 + 4; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f1286($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
$l4 = 1;
$l5 = 4;
while (true) {
do {
do {
$t0 = ($l5 === 0);
if ($t0) { break 1; }
f1285(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]) & 1;
if ($t2) { break 2; }
$l4 = 0;
} while (false);
$t3 = $l0 + 4; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = (unpack('V', $__hbM, $t7)[1]) | (($l3 << (4 & 31)) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1287($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1286(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]) & 1;
if ($t1) { break 1; }
$l3 = 4294967295;
break 2;
} while (false);
do {
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t3) { break 1; }
$l3 = 0;
$t4 = ($l4 !== 4294967295);
if ($t4) { break 2; }
} while (false);
$l3 = 2;
$t5 = ($l4 > 56319);
if ($t5) { break 1; }
$t6 = f621(($l1 + 48) & 0xFFFFFFFF);
$t7 = (($t6 & 16776961) !== 7691265);
if ($t7) { break 1; }
$l3 = 2;
$t8 = $l1 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 56; $t10 = ($l5 + 2) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f1286($l2, $l1);
do {
do {
$t11 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) !== 1);
if ($t12) { break 1; }
$t13 = $l2 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l6 = unpack('V', $__hbM, $t13)[1];
$t14 = (($l6 & 4294966272) === 56320);
if ($t14) { break 2; }
} while (false);
$t15 = $l1 + 56; $t16 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
break 2;
} while (false);
$l4 = ((((($l4 << (10 & 31)) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
$l3 = 1;
} while (false);
$t17 = $l0 + 4; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1288($l0) {
global $__hbM, $__hbN;
$t0 = f1289();
f306(($l0 + 152) & 0xFFFFFFFF, $t0);
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 56; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
return 0;
}

function f1289() {
$t0 = f509(1077324, 4, 1077328, 26);
return $t0;
}

function f1290($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1284(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 4294967295;
do {
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 52; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l5 === (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 125);
if ($t6) { break 2; }
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1 + 56; $t9 = ($l5 + 1) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = $l4;
break 2;
} while (false);
} while (false);
$t10 = $l0 + 4; $t11 = $l6; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1291($l0) {
$l1 = 0;
$l1 = 1;
do {
$t0 = ((($l0 + 4294967285) & 0xFFFFFFFF) < 2);
if ($t0) { break 1; }
$t1 = ($l0 === 133);
if ($t1) { break 1; }
$t2 = ($l0 === 160);
if ($t2) { break 1; }
$t3 = ($l0 === 5760);
if ($t3) { break 1; }
$t4 = ($l0 === 8239);
if ($t4) { break 1; }
$t5 = ($l0 === 8287);
if ($t5) { break 1; }
$t6 = ($l0 === 12288);
if ($t6) { break 1; }
$t7 = ($l0 === 65279);
if ($t7) { break 1; }
$l1 = (int)(((($l0 + 4294959104) & 0xFFFFFFFF) < 12));
} while (false);
return $l1;
}

function f1292($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f514($l0);
$t1 = $l0 + 64; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 48; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f570($l1, unpack('V', $__hbM, $t1)[1], ((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t4);
return 1;
}

function f1293($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f514($l0);
$t1 = (($l0 + 73) & 0xFFFFFFFF); $t2 = 1; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l0 + 64; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 56; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 48; if ($t5 + 4 > $__hbN) __oob($t5);
f579(($l0 + 176) & 0xFFFFFFFF, unpack('V', $__hbM, $t3)[1], ((unpack('V', $__hbM, $t4)[1]) - (unpack('V', $__hbM, $t5)[1])) & 0xFFFFFFFF);
return 2;
}

function f1294($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f514($l0);
$t1 = $l0 + 64; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 48; if ($t3 + 4 > $__hbN) __oob($t3);
f579(($l0 + 176) & 0xFFFFFFFF, unpack('V', $__hbM, $t1)[1], ((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF);
return 2;
}

function f1295($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
$t2 = $l0 + 75; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ord($__hbM[$t2]);
if ($t3) { break 1; }
$t4 = (($l0 + 75) & 0xFFFFFFFF); $t5 = 1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
f672(($l3 + 4) & 0xFFFFFFFF, $l1, ((unpack('V', $__hbM, $t7)[1]) - $l1) & 0xFFFFFFFF, 1070700, 3, 1070703, 7);
$t8 = $l3 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) === 4294967295);
if ($t9) { break 1; }
$t10 = $l3 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = $l3 + 24; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 4; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l3 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l3 + 20; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l0 + 216; if ($t17 + 4 > $__hbN) __oob($t17);
f709(($l3 + 28) & 0xFFFFFFFF, unpack('V', $__hbM, $t16)[1], $l1, unpack('V', $__hbM, $t17)[1]);
$t18 = $l3 + 36; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 8; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l3 + 28; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l2; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
f26(($l3 + 16) & 0xFFFFFFFF);
} while (false);
$t24 = $l3 + 32; $t25 = 24; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 28; $t27 = $l3; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
do {
$t28 = f1296($l2, 1070710, ($l3 + 28) & 0xFFFFFFFF);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
f2990(1068856, 43, ($l3 + 47) & 0xFFFFFFFF, 1068980, 1070724);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f1296($l0, $l1, $l2) {
$t0 = f2956($l0, 1090768, $l1, $l2);
return $t0;
}

function f1297($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l4 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l4; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 123);
if ($t4) { break 2; }
} while (false);
f1287(($l3 + 24) & 0xFFFFFFFF, $l0);
$t5 = $l3 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l3 + 24; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
break 2;
} while (false);
$t7 = f514($l0);
f1290(($l3 + 32) & 0xFFFFFFFF, $l0);
$t8 = $l3 + 36; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l3 + 32; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
} while (false);
do {
do {
do {
do {
do {
$t10 = ($l5 + 1) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 3; } else { break 1; }
} while (false);
$t11 = $l2; $t12 = 0; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
break 4;
} while (false);
do {
$t13 = ($l4 < 128);
if ($t13) { break 1; }
$t14 = $l3 + 44; $t15 = 0; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
f395(($l3 + 16) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t16 = $l3 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$l5 = unpack('V', $__hbM, $t16)[1];
do {
$t17 = $l1 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$l4 = unpack('V', $__hbM, $t18)[1];
$t19 = $l3 + 20; if ($t19 + 4 > $__hbN) __oob($t19);
$l0 = unpack('V', $__hbM, $t19)[1];
$t20 = ((((unpack('V', $__hbM, $t17)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t20) { break 1; }
f2851($l1, $l0);
$t21 = $l1 + 4; if ($t21 + 4 > $__hbN) __oob($t21);
$l4 = unpack('V', $__hbM, $t21)[1];
} while (false);
do {
$t22 = ($l0 === 0);
if ($t22) { break 1; }
__copy($__hbM, $l4, $l5, $l0);
} while (false);
$t23 = $l1 + 4; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l1 + 4; $t25 = ((unpack('V', $__hbM, $t23)[1]) + $l0) & 0xFFFFFFFF; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
break 4;
} while (false);
do {
$t26 = $l1 + 4; if ($t26 + 4 > $__hbN) __oob($t26);
$l0 = unpack('V', $__hbM, $t26)[1];
$t27 = $l1 + 8; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ($l0 !== (unpack('V', $__hbM, $t27)[1]));
if ($t28) { break 1; }
f2856($l1);
$t29 = $l1 + 4; if ($t29 + 4 > $__hbN) __oob($t29);
$l0 = unpack('V', $__hbM, $t29)[1];
} while (false);
$t30 = $l0; $t31 = $l4; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = $l1 + 4; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l1 + 4; $t34 = ((unpack('V', $__hbM, $t32)[1]) + 1) & 0xFFFFFFFF; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
break 3;
} while (false);
f1295($l0, $l4, $l1);
break 2;
} while (false);
do {
do {
$t35 = ($l4 === 65533);
if ($t35) { break 1; }
$t36 = ($l4 >= 128);
if ($t36) { break 2; }
do {
$t37 = $l1 + 4; if ($t37 + 4 > $__hbN) __oob($t37);
$l0 = unpack('V', $__hbM, $t37)[1];
$t38 = $l1 + 8; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = ($l0 !== (unpack('V', $__hbM, $t38)[1]));
if ($t39) { break 1; }
f2856($l1);
$t40 = $l1 + 4; if ($t40 + 4 > $__hbN) __oob($t40);
$l0 = unpack('V', $__hbM, $t40)[1];
} while (false);
$t41 = $l0; $t42 = $l4; if ($t41 + 1 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255);
$t43 = $l1 + 4; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l1 + 4; $t45 = ((unpack('V', $__hbM, $t43)[1]) + 1) & 0xFFFFFFFF; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
break 3;
} while (false);
$t46 = $l0 + 75; if ($t46 + 1 > $__hbN) __oob($t46);
$t47 = ((ord($__hbM[$t46])) === 0);
if ($t47) { break 1; }
do {
$t48 = $l1 + 8; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = $l1 + 4; if ($t49 + 4 > $__hbN) __oob($t49);
$l0 = unpack('V', $__hbM, $t49)[1];
$t50 = ((((unpack('V', $__hbM, $t48)[1]) - $l0) & 0xFFFFFFFF) > 6);
if ($t50) { break 1; }
f2851($l1, 7);
$t51 = $l1 + 4; if ($t51 + 4 > $__hbN) __oob($t51);
$l0 = unpack('V', $__hbM, $t51)[1];
} while (false);
$t52 = 0 + 1070706; if ($t52 + 4 > $__hbN) __oob($t52);
$t53 = $l0 + 3; $t54 = unpack('V', $__hbM, $t52)[1]; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = 0 + 1070703; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = $l0; $t57 = unpack('V', $__hbM, $t55)[1]; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 4; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = $l1 + 4; $t60 = ((unpack('V', $__hbM, $t58)[1]) + 7) & 0xFFFFFFFF; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
break 2;
} while (false);
$t61 = $l3 + 44; $t62 = 0; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
f395(($l3 + 8) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t63 = $l3 + 8; if ($t63 + 4 > $__hbN) __oob($t63);
$l5 = unpack('V', $__hbM, $t63)[1];
do {
$t64 = $l1 + 8; if ($t64 + 4 > $__hbN) __oob($t64);
$t65 = $l1 + 4; if ($t65 + 4 > $__hbN) __oob($t65);
$l4 = unpack('V', $__hbM, $t65)[1];
$t66 = $l3 + 12; if ($t66 + 4 > $__hbN) __oob($t66);
$l0 = unpack('V', $__hbM, $t66)[1];
$t67 = ((((unpack('V', $__hbM, $t64)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t67) { break 1; }
f2851($l1, $l0);
$t68 = $l1 + 4; if ($t68 + 4 > $__hbN) __oob($t68);
$l4 = unpack('V', $__hbM, $t68)[1];
} while (false);
do {
$t69 = ($l0 === 0);
if ($t69) { break 1; }
__copy($__hbM, $l4, $l5, $l0);
} while (false);
$t70 = $l1 + 4; if ($t70 + 4 > $__hbN) __oob($t70);
$t71 = $l1 + 4; $t72 = ((unpack('V', $__hbM, $t70)[1]) + $l0) & 0xFFFFFFFF; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f1298($l0, $l1) {
$t0 = f447(1076984, 31);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1299($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0 + 64; if ($t0 + 4 > $__hbN) __oob($t0);
f1300(($l4 + 4) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1], ($l1) ? $l2 : 0, $l3);
$t1 = (($l0 + 74) & 0xFFFFFFFF); $t2 = 1; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1300($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 16; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = f2621($l6, ($l5 + 16) & 0xFFFFFFFF);
$l11 = $t2;
$t3 = $l5 + 20; $t4 = ($l5 + 16) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l7 = 1;
f460($l1, 1, $l6);
$t5 = $l5 + 28; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 24; $t8 = ($l5 + 20) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f1325(($l5 + 8) & 0xFFFFFFFF, $l1, $l11, ($l5 + 24) & 0xFFFFFFFF, 1067480);
$t9 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l8 = unpack('V', $__hbM, $t10)[1];
do {
do {
$t11 = $l5 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) !== 1);
if ($t12) { break 1; }
$l7 = ($l6 + $l8) & 0xFFFFFFFF;
$t13 = $l7; if ($t13 + 1 > $__hbN) __oob($t13);
$l9 = ord($__hbM[$t13]);
$l10 = (($l11 & 0xFFFFFFFF)) >> (25 & 31);
$t14 = $l7; $t15 = $l10; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (((($l6 + ((unpack('V', $__hbM, $t16)[1]) & (($l8 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l10; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l1 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l1 + 12; $t21 = ((unpack('V', $__hbM, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l1 + 8; $t24 = ((unpack('V', $__hbM, $t22)[1]) - ($l9 & 1)) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$l7 = 0;
$l1 = ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t25 = (($l1 + 4294967292) & 0xFFFFFFFF); $t26 = $l4; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = (($l1 + 4294967288) & 0xFFFFFFFF); $t28 = $l3; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l1 + 4294967284) & 0xFFFFFFFF); $t30 = $l2; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$l1 = ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t31 = $l6; if ($t31 + 8 > $__hbN) __oob($t31);
$l11 = unpack('P', $__hbM, $t31)[1];
$t32 = (($l1 + 4294967292) & 0xFFFFFFFF); $t33 = $l4; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l6; $t35 = $l3; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 4; $t37 = $l11; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
} while (false);
$t38 = $l0; $t39 = $l7; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f1301($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1304(($l4 + 12) & 0xFFFFFFFF, $l0, $l1);
$t0 = $l0 + 56; $t1 = ($l1 + 1) & 0xFFFFFFFF; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 31; $t3 = 1; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
f532($l0, ($l4 + 12) & 0xFFFFFFFF, 1, ($l4 + 31) & 0xFFFFFFFF);
$t4 = $l0 + 56; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4 + 20; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l4 + 40; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l4 + 12; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l4 + 32; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l4 + 31; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = f1303($l0, ($l4 + 32) & 0xFFFFFFFF, $l1, $l1, ord($__hbM[$t11]), $l2, $l3);
$l0 = $t12;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1302($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1304($l4, $l0, $l1);
$l5 = 1;
do {
do {
$l6 = ($l1 + 1) & 0xFFFFFFFF;
$t0 = $l0 + 52; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l6 === (unpack('V', $__hbM, $t0)[1]));
if ($t1) { break 1; }
do {
do {
$t2 = $l6; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) !== 10);
if ($t3) { break 1; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t4 = $l4 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ($l1 !== (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 1; }
f2856($l4);
$t7 = $l4 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
} while (false);
$t8 = $l1; $t9 = 10; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
$t10 = $l4 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l4 + 4; $t12 = ((unpack('V', $__hbM, $t10)[1]) + 1) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$l1 = $l6;
} while (false);
$t13 = $l4 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4 + 24; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l4; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l4 + 16; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = f1303($l0, ($l4 + 16) & 0xFFFFFFFF, $l1, $l6, 1, $l2, $l3);
$l5 = $t19;
break 2;
} while (false);
$t20 = f538($l0);
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l5;
}

function f1303($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l7;
$t0 = $l7 + 15; $t1 = $l4; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
while (true) {
$t2 = $l0 + 60; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = unpack('V', $__hbM, $t2)[1];
do {
do {
while (true) {
do {
$t3 = ($l8 >= $l2);
if ($t3) { break 1; }
$t4 = $l0 + 52; if ($t4 + 4 > $__hbN) __oob($t4);
$l9 = unpack('V', $__hbM, $t4)[1];
$l4 = 0;
do {
while (true) {
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$t5 = ($l10 === $l9);
if ($t5) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t6 = $l10; if ($t6 + 1 > $__hbN) __oob($t6);
$l10 = ord($__hbM[$t6]);
$t7 = $l10 + 1087104; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = ((ord($__hbM[$t7])) === 0);
if ($t8) { continue 1; }
break;
}
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$t9 = $l0 + 56; $t10 = $l9; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 64; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 48; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f515(unpack('V', $__hbM, $t11)[1], ($l9 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t13);
$l5 = 1;
break 4;
} while (false);
$l11 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
do {
$t14 = ($l4 !== 32);
if ($t14) { break 1; }
$l2 = $l11;
continue 3;
} while (false);
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l9;
$t15 = $l10; if ($t15 + 1 > $__hbN) __oob($t15);
$l10 = ord($__hbM[$t15]);
$t16 = $l10 + 1087104; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = ((ord($__hbM[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
break;
}
$l4 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l2 + $l4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t18 = ($l10 !== 36);
if ($t18) { break 1; }
$l10 = ($l4 + 1) & 0xFFFFFFFF;
$t19 = $l0 + 52; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l10 === (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 10; }
$t21 = $l10; if ($t21 + 1 > $__hbN) __oob($t21);
$t22 = ((ord($__hbM[$t21])) !== 123);
if ($t22) { break 10; }
do {
$t23 = $l1 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l1 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$l2 = unpack('V', $__hbM, $t24)[1];
$l10 = ($l4 - $l3) & 0xFFFFFFFF;
$t25 = ((((unpack('V', $__hbM, $t23)[1]) - $l2) & 0xFFFFFFFF) >= $l10);
if ($t25) { break 1; }
f2851($l1, $l10);
$t26 = $l1 + 4; if ($t26 + 4 > $__hbN) __oob($t26);
$l2 = unpack('V', $__hbM, $t26)[1];
} while (false);
do {
$t27 = ($l10 === 0);
if ($t27) { break 1; }
__copy($__hbM, $l2, $l3, $l10);
} while (false);
$t28 = $l1 + 4; if ($t28 + 4 > $__hbN) __oob($t28);
$l2 = ((unpack('V', $__hbM, $t28)[1]) + $l10) & 0xFFFFFFFF;
$t29 = $l1 + 4; $t30 = $l2; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$l3 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t31 = $l1 + 8; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l1 + 4; if ($t32 + 4 > $__hbN) __oob($t32);
$l9 = unpack('V', $__hbM, $t32)[1];
$l2 = ($l4 - $l3) & 0xFFFFFFFF;
$t33 = ((((unpack('V', $__hbM, $t31)[1]) - $l9) & 0xFFFFFFFF) >= $l2);
if ($t33) { break 1; }
f2851($l1, $l2);
$t34 = $l1 + 4; if ($t34 + 4 > $__hbN) __oob($t34);
$l9 = unpack('V', $__hbM, $t34)[1];
} while (false);
do {
$t35 = ($l2 === 0);
if ($t35) { break 1; }
__copy($__hbM, $l9, $l3, $l2);
} while (false);
$t36 = $l1 + 4; if ($t36 + 4 > $__hbN) __oob($t36);
$l2 = ((unpack('V', $__hbM, $t36)[1]) + $l2) & 0xFFFFFFFF;
$t37 = $l1 + 4; $t38 = $l2; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$l3 = ($l4 + 1) & 0xFFFFFFFF;
do {
$t39 = ($l10 + 4294967204) & 0xFFFFFFFF;
if ($t39 === 0) { break 6; } elseif ($t39 === 1) { break 4; } elseif ($t39 === 2) { break 4; } elseif ($t39 === 3) { break 4; } elseif ($t39 === 4) { break 1; } else { break 3; }
} while (false);
$l5 = $l6;
} while (false);
$t40 = $l0 + 56; $t41 = $l3; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7 + 15; if ($t42 + 1 > $__hbN) __oob($t42);
$t43 = $l1; if ($t43 + 4 > $__hbN) __oob($t43);
$l4 = unpack('V', $__hbM, $t43)[1];
f1299($l0, ord($__hbM[$t42]), $l4, ($l2 - $l4) & 0xFFFFFFFF);
break 9;
} while (false);
$t44 = ($l10 === 13);
if ($t44) { break 2; }
} while (false);
do {
$t45 = $l3; if ($t45 + 2 > $__hbN) __oob($t45);
$l10 = (ord($__hbM[$t45]) | (ord($__hbM[$t45 + 1]) << 8));
$t46 = ($l10 !== 48575);
if ($t46) { break 1; }
$t47 = $l0 + 75; if ($t47 + 1 > $__hbN) __oob($t47);
$t48 = (ord($__hbM[$t47])) & 1;
if ($t48) { break 4; }
} while (false);
$l9 = $l10 >> (8 & 31);
do {
$t49 = $l1 + 8; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = ((((unpack('V', $__hbM, $t49)[1]) - $l2) & 0xFFFFFFFF) > 2);
if ($t50) { break 1; }
f2851($l1, 3);
$t51 = $l1 + 4; if ($t51 + 4 > $__hbN) __oob($t51);
$l2 = unpack('V', $__hbM, $t51)[1];
} while (false);
$t52 = $l2 + 2; $t53 = $l9; if ($t52 + 1 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255);
$t54 = $l2 + 1; $t55 = $l10; if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$t56 = $l2; $t57 = 239; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
$l10 = 3;
break 4;
} while (false);
$t58 = $l0 + 52; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = ($l3 === (unpack('V', $__hbM, $t58)[1]));
if ($t59) { break 5; }
do {
$t60 = $l3; if ($t60 + 1 > $__hbN) __oob($t60);
$t61 = ((ord($__hbM[$t60])) !== 10);
if ($t61) { break 1; }
$l4 = $l3;
break 6;
} while (false);
do {
$t62 = $l1 + 8; if ($t62 + 4 > $__hbN) __oob($t62);
$t63 = ($l2 !== (unpack('V', $__hbM, $t62)[1]));
if ($t63) { break 1; }
f2856($l1);
$t64 = $l1 + 4; if ($t64 + 4 > $__hbN) __oob($t64);
$l2 = unpack('V', $__hbM, $t64)[1];
} while (false);
$t65 = $l2; $t66 = 10; if ($t65 + 1 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255);
$t67 = $l1 + 4; if ($t67 + 4 > $__hbN) __oob($t67);
$t68 = $l1 + 4; $t69 = ((unpack('V', $__hbM, $t67)[1]) + 1) & 0xFFFFFFFF; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
break 5;
} while (false);
$t70 = $l0 + 56; $t71 = $l3; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
f532($l0, $l1, 1, ($l7 + 15) & 0xFFFFFFFF);
$t72 = $l0 + 56; if ($t72 + 4 > $__hbN) __oob($t72);
$l10 = unpack('V', $__hbM, $t72)[1];
$t73 = (__s32((($l10 - $l3) & 0xFFFFFFFF)) <= __s32(4294967295));
if ($t73) { break 3; }
$l4 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l3 = $l10;
break 4;
} while (false);
do {
$t74 = $l1 + 8; if ($t74 + 4 > $__hbN) __oob($t74);
$t75 = ((((unpack('V', $__hbM, $t74)[1]) - $l2) & 0xFFFFFFFF) > 6);
if ($t75) { break 1; }
f2851($l1, 7);
$t76 = $l1 + 4; if ($t76 + 4 > $__hbN) __oob($t76);
$l2 = unpack('V', $__hbM, $t76)[1];
} while (false);
$t77 = 0 + 1070706; if ($t77 + 4 > $__hbN) __oob($t77);
$t78 = $l2 + 3; $t79 = unpack('V', $__hbM, $t77)[1]; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = 0 + 1070703; if ($t80 + 4 > $__hbN) __oob($t80);
$t81 = $l2; $t82 = unpack('V', $__hbM, $t80)[1]; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
$l10 = 7;
} while (false);
$t83 = $l1 + 4; if ($t83 + 4 > $__hbN) __oob($t83);
$t84 = $l1 + 4; $t85 = ((unpack('V', $__hbM, $t83)[1]) + $l10) & 0xFFFFFFFF; if ($t84 + 4 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255); $__hbM[$t84 + 1] = chr(($t85 >> 8) & 255); $__hbM[$t84 + 2] = chr(($t85 >> 16) & 255); $__hbM[$t84 + 3] = chr(($t85 >> 24) & 255);
$l3 = ($l4 + 3) & 0xFFFFFFFF;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
f2953(1070740, 48, 1070788);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l4 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$__hbG0 = ($l7 + 16) & 0xFFFFFFFF;
return $l5;
}

function f1304($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$l2 = ($l2 - $l4) & 0xFFFFFFFF;
$l5 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t1 = $l1 + 216; if ($t1 + 4 > $__hbN) __oob($t1);
f531($l3, (($l5 > 16)) ? $l5 : 16, unpack('V', $__hbM, $t1)[1]);
do {
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l3 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
$t4 = ((((unpack('V', $__hbM, $t2)[1]) - $l1) & 0xFFFFFFFF) >= $l2);
if ($t4) { break 1; }
f2851($l3, $l2);
$t5 = $l3 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
} while (false);
do {
$t6 = ($l2 === 0);
if ($t6) { break 1; }
__copy($__hbM, $l1, $l4, $l2);
} while (false);
$t7 = $l3 + 8; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l3 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l3 + 4; $t12 = ((unpack('V', $__hbM, $t10)[1]) + $l2) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1305($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l0 + 60; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$l3 = $l2;
while (true) {
do {
do {
do {
do {
$t2 = ($l1 >= $l3);
if ($t2) { break 1; }
$t3 = $l0 + 52; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$l5 = 0;
while (true) {
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$t4 = ($l6 === $l4);
if ($t4) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t5 = $l6; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (ord($__hbM[$t5])) + 1088896; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) === 0);
if ($t7) { continue 1; }
break;
}
$l4 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l3 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
$t8 = ($l4 === 32);
if ($t8) { break 4; }
$l5 = ($l3 + $l4) & 0xFFFFFFFF;
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l6;
$t9 = $l5; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = (ord($__hbM[$t9])) + 1088896; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 0);
if ($t11) { continue 1; }
break;
}
$l4 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l3 + $l4) & 0xFFFFFFFF;
} while (false);
$t12 = $l0 + 56; $t13 = $l4; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$s0 = (($l4 > $l2)) ? 4294967207 : 0;
return $s0;
} while (false);
$l3 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1306($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
while (true) {
$t0 = f514($l0);
$t1 = $l0 + 60; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
do {
do {
while (true) {
do {
$t3 = ($l2 >= $l3);
if ($t3) { break 1; }
$t4 = $l0 + 52; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$l5 = 0;
do {
while (true) {
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$t5 = ($l6 === $l4);
if ($t5) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t6 = $l6; if ($t6 + 1 > $__hbN) __oob($t6);
$l6 = ord($__hbM[$t6]);
$t7 = $l6 + 1088384; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = ((ord($__hbM[$t7])) === 0);
if ($t8) { continue 1; }
break;
}
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$t9 = $l0 + 56; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 4;
} while (false);
$l7 = ($l3 + 32) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
do {
$t11 = ($l5 !== 32);
if ($t11) { break 1; }
$l3 = $l7;
continue 3;
} while (false);
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$l4 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l4;
$t12 = $l6; if ($t12 + 1 > $__hbN) __oob($t12);
$l6 = ord($__hbM[$t12]);
$t13 = $l6 + 1088384; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ((ord($__hbM[$t13])) === 0);
if ($t14) { continue 1; }
break;
}
break;
}
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t15 = $l0 + 56; $t16 = ($l3 + $l5) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = ($l6 !== 60);
if ($t17) { break 1; }
$t18 = f621($l1);
$l5 = $t18;
$t19 = (($l5 & 1) === 0);
if ($t19) { break 1; }
$l5 = $l5 >> (16 & 31);
$t20 = ((((($l5 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t20) { break 1; }
$l5 = (($l5 & 255) + 4294967263) & 0xFFFFFFFF;
$t21 = ($l5 > 29);
if ($t21) { continue 2; }
$t22 = ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 536887297) === 0);
if ($t22) { continue 2; }
} while (false);
break;
}
return 167;
}

function f1307($l0) {
f142();
$t0 = f138($l0, 4);
return $t0;
}

function f1308($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 540; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = f2790(unpack('V', $__hbM, $t0)[1]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 184; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = $l0 + 180; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = $l3 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l0 + 304; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 308; if ($t9 + 4 > $__hbN) __oob($t9);
f2784(($l1 + 8) & 0xFFFFFFFF, $l4, $l3, unpack('V', $__hbM, $t8)[1], unpack('V', $__hbM, $t9)[1]);
$t10 = $l1 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l1 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = f399(unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1], 1070852, 5);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
f773(($l0 + 320) & 0xFFFFFFFF);
$t14 = f1309($l4, $l3);
$l2 = $t14;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f1309($l0, $l1) {
$t0 = f447(1083055, 21);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1310($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
f767($l2, $l1);
$t0 = $l2; if ($t0 + 8 > $__hbN) __oob($t0);
$l10 = unpack('P', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = $l1 + 296; $t3 = unpack('P', $__hbM, $t1)[1]; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 288; $t5 = $l10; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
f1112($l2, $l1);
$t6 = $l1 + 553; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = $l1 + 553; $t8 = (ord($__hbM[$t6])) | 128; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
f1150(($l2 + 48) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 72; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l2 + 40; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l2 + 64; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l2 + 32; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
do {
$t15 = $l1 + 540; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = f2791(unpack('V', $__hbM, $t15)[1]);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = $l1 + 536; if ($t18 + 1 > $__hbN) __oob($t18);
$t19 = (((ord($__hbM[$t18])) & 1) === 0);
if ($t19) { break 1; }
$t20 = $l1 + 232; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ((unpack('V', $__hbM, $t20)[1]) === 0);
if ($t21) { break 1; }
f1311($l1, ($l2 + 32) & 0xFFFFFFFF);
} while (false);
$l3 = 4;
$t22 = $l1 + 184; if ($t22 + 4 > $__hbN) __oob($t22);
$l4 = unpack('V', $__hbM, $t22)[1];
$l5 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$t23 = $l1 + 180; if ($t23 + 4 > $__hbN) __oob($t23);
$l6 = unpack('V', $__hbM, $t23)[1];
$t24 = $l1 + 544; if ($t24 + 4 > $__hbN) __oob($t24);
$l7 = unpack('V', $__hbM, $t24)[1];
$t25 = $l1 + 308; if ($t25 + 4 > $__hbN) __oob($t25);
$l8 = unpack('V', $__hbM, $t25)[1];
do {
do {
$t26 = ($l4 === 0);
if ($t26) { break 1; }
do {
$t27 = $l7 + 8; if ($t27 + 4 > $__hbN) __oob($t27);
$l9 = unpack('V', $__hbM, $t27)[1];
$t28 = $l9 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$l3 = unpack('V', $__hbM, $t28)[1];
$t29 = ($l5 > $l3);
if ($t29) { break 1; }
$l3 = (($l3 - $l5) & 0xFFFFFFFF) & 4294967292;
$t30 = $l9; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = ($l3 < (unpack('V', $__hbM, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l9 + 16; $t33 = $l3; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
break 2;
} while (false);
$t34 = f2853($l7, 4, $l5);
$l3 = $t34;
$t35 = ($l3 === 0);
if ($t35) { break 2; }
} while (false);
$t36 = $l2 + 92; $t37 = $l7; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 88; $t39 = $l4; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 84; $t41 = 0; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 80; $t43 = $l3; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
f497(($l2 + 80) & 0xFFFFFFFF, $l6, ($l6 + $l5) & 0xFFFFFFFF, $l2);
$t44 = $l0 + 4; $t45 = $l8; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0; $t47 = 0; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 32; if ($t48 + 8 > $__hbN) __oob($t48);
$t49 = $l0 + 68; $t50 = unpack('P', $__hbM, $t48)[1]; if ($t49 + 8 > $__hbN) __oob($t49);
__st64($__hbM, $t49, $t50);
$t51 = $l2 + 40; if ($t51 + 8 > $__hbN) __oob($t51);
$t52 = $l0 + 76; $t53 = unpack('P', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l1 + 304; if ($t54 + 8 > $__hbN) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__hbM, $t54)[1]; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$t57 = $l2 + 80; if ($t57 + 8 > $__hbN) __oob($t57);
$t58 = $l0 + 16; $t59 = unpack('P', $__hbM, $t57)[1]; if ($t58 + 8 > $__hbN) __oob($t58);
__st64($__hbM, $t58, $t59);
$t60 = $l2 + 88; if ($t60 + 8 > $__hbN) __oob($t60);
$t61 = $l0 + 24; $t62 = unpack('P', $__hbM, $t60)[1]; if ($t61 + 8 > $__hbN) __oob($t61);
__st64($__hbM, $t61, $t62);
$t63 = $l2; if ($t63 + 8 > $__hbN) __oob($t63);
$t64 = $l0 + 32; $t65 = unpack('P', $__hbM, $t63)[1]; if ($t64 + 8 > $__hbN) __oob($t64);
__st64($__hbM, $t64, $t65);
$t66 = $l2 + 8; if ($t66 + 8 > $__hbN) __oob($t66);
$t67 = $l0 + 40; $t68 = unpack('P', $__hbM, $t66)[1]; if ($t67 + 8 > $__hbN) __oob($t67);
__st64($__hbM, $t67, $t68);
$t69 = $l2 + 16; if ($t69 + 4 > $__hbN) __oob($t69);
$t70 = $l0 + 48; $t71 = unpack('V', $__hbM, $t69)[1]; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 540; if ($t72 + 4 > $__hbN) __oob($t72);
$l1 = unpack('V', $__hbM, $t72)[1];
$t73 = $l0 + 84; $t74 = 4294967295; if ($t73 + 8 > $__hbN) __oob($t73);
__st64($__hbM, $t73, $t74);
$t75 = $l0 + 92; $t76 = $l1; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 56; if ($t77 + 8 > $__hbN) __oob($t77);
$t78 = $l0 + 60; $t79 = unpack('P', $__hbM, $t77)[1]; if ($t78 + 8 > $__hbN) __oob($t78);
__st64($__hbM, $t78, $t79);
$t80 = $l2 + 48; if ($t80 + 8 > $__hbN) __oob($t80);
$t81 = $l0 + 52; $t82 = unpack('P', $__hbM, $t80)[1]; if ($t81 + 8 > $__hbN) __oob($t81);
__st64($__hbM, $t81, $t82);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1311($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0 + 232; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 232; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 224; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0 + 228; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l0 + 224; $t6 = 68719476736; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$l3 = __mul32($l3, 96);
$t7 = $l2 + 28; $t8 = ($l5 + $l3) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 24; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 20; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 16; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l6 = ($l2 + 52) & 0xFFFFFFFF;
do {
do {
while (true) {
$t15 = ($l3 === 0);
if ($t15) { break 2; }
$l7 = ($l5 + 96) & 0xFFFFFFFF;
$t16 = $l2 + 20; $t17 = $l7; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 32; if ($t18 + 4 > $__hbN) __oob($t18);
$l8 = unpack('V', $__hbM, $t18)[1];
$t19 = ($l8 === 4294967295);
if ($t19) { break 2; }
$t20 = $l5; if ($t20 + 4 > $__hbN) __oob($t20);
$l4 = unpack('V', $__hbM, $t20)[1];
$t21 = $l2 + 48; $t22 = $l8; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l5 + 24; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l2 + 40; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l5 + 16; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l2 + 32; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
__copy($__hbM, $l6, ($l5 + 36) & 0xFFFFFFFF, 60);
f348($l0, ($l2 + 32) & 0xFFFFFFFF);
$t29 = $l0 + 553; if ($t29 + 1 > $__hbN) __oob($t29);
$l5 = ord($__hbM[$t29]);
$t30 = $l0 + 553; $t31 = $l5 | 4; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
f285(($l2 + 8) & 0xFFFFFFFF, $l0, 0);
$t32 = $l2 + 12; if ($t32 + 4 > $__hbN) __oob($t32);
$l8 = unpack('V', $__hbM, $t32)[1];
$t33 = $l2 + 8; if ($t33 + 1 > $__hbN) __oob($t33);
$l9 = ord($__hbM[$t33]);
$t34 = $l0 + 553; $t35 = $l5; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
do {
$t36 = $l1 + 4; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = ($l4 >= (unpack('V', $__hbM, $t36)[1]));
if ($t37) { break 1; }
f2604($l2, $l1);
$t38 = $l2 + 4; if ($t38 + 4 > $__hbN) __oob($t38);
$l5 = unpack('V', $__hbM, $t38)[1];
$t39 = ($l4 >= $l5);
if ($t39) { break 4; }
$t40 = $l2; if ($t40 + 4 > $__hbN) __oob($t40);
$l5 = ((unpack('V', $__hbM, $t40)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t41 = $l5 + 4; $t42 = $l8; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5; $t44 = $l9; if ($t43 + 1 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255);
} while (false);
$l3 = ($l3 + 4294967200) & 0xFFFFFFFF;
$l5 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1318(($l2 + 16) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 112) & 0xFFFFFFFF;
return;
} while (false);
f2967($l4, $l5, 1070860);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1312($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 308; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (__s32((unpack('V', $__hbM, $t0)[1])) > __s32(4294967295));
if ($t1) { break 1; }
$t2 = f1313();
$l1 = $t2;
} while (false);
return $l1;
}

function f1313() {
$t0 = f447(1072462, 33);
return $t0;
}

function f1314($l0, $l1) {
$l2 = 0;
$t0 = f2563($l0);
$l2 = ($t0) ? 65 : 1;
$t1 = f2793($l0);
$l2 = ($t1) ? ($l2 | 4) : $l2;
do {
do {
$t2 = $l1 & 256;
if ($t2) { break 1; }
$t3 = f2789($l0);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
} while (false);
$l2 = $l2 | 8;
} while (false);
return $l2;
}

